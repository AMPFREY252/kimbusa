<?php
/**
 * Events Routes
 */

/**
 * Handle get all events
 */
function handleGetEvents() {
    $db = Database::getInstance();
    $conn = $db->getConnection();

    $page = (int)($_REQUEST['page'] ?? 1);
    $limit = (int)($_REQUEST['limit'] ?? 10);
    $offset = ($page - 1) * $limit;
    $type = sanitizeInput($_REQUEST['type'] ?? '');
    $status = sanitizeInput($_REQUEST['status'] ?? '');
    $search = sanitizeInput($_REQUEST['search'] ?? '');

    // Build WHERE conditions
    $whereConditions = [];
    $params = [];

    if (!empty($type)) {
        $whereConditions[] = "event_type = ?";
        $params[] = $type;
    }

    if (!empty($status)) {
        $whereConditions[] = "status = ?";
        $params[] = $status;
    }

    if (!empty($search)) {
        $whereConditions[] = "(title LIKE ? OR description LIKE ? OR location LIKE ?)";
        $searchParam = "%$search%";
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
    }

    $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';

    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM events $whereClause";
    $countStmt = $conn->prepare($countSql);
    $countStmt->execute($params);
    $total = $countStmt->fetch()['total'];

    // Get events
    $sql = "
        SELECT e.*, u.first_name as organizer_first_name, u.last_name as organizer_last_name
        FROM events e
        LEFT JOIN users u ON e.organizer_id = u.id
        $whereClause
        ORDER BY e.date ASC
        LIMIT ? OFFSET ?
    ";

    $params[] = $limit;
    $params[] = $offset;

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $events = $stmt->fetchAll();

    // Format events
    $formattedEvents = array_map(function($event) {
        return [
            'id' => $event['id'],
            'title' => $event['title'],
            'description' => $event['description'],
            'date' => $event['date'],
            'time' => $event['time'],
            'location' => $event['location'],
            'eventType' => $event['event_type'],
            'status' => $event['status'],
            'organizer' => [
                'firstName' => $event['organizer_first_name'],
                'lastName' => $event['organizer_last_name']
            ],
            'maxAttendees' => $event['max_attendees'],
            'registrationDeadline' => $event['registration_deadline'],
            'createdAt' => $event['created_at']
        ];
    }, $events);

    $pages = ceil($total / $limit);

    Response::paginated($formattedEvents, $page, $limit, $total);
}

/**
 * Handle get upcoming events
 */
function handleGetUpcomingEvents() {
    $db = Database::getInstance();
    $conn = $db->getConnection();

    $stmt = $conn->prepare("
        SELECT e.*, u.first_name as organizer_first_name, u.last_name as organizer_last_name
        FROM events e
        LEFT JOIN users u ON e.organizer_id = u.id
        WHERE e.status = 'upcoming' AND e.date >= CURDATE()
        ORDER BY e.date ASC
        LIMIT 10
    ");

    $stmt->execute();
    $events = $stmt->fetchAll();

    // Format events
    $formattedEvents = array_map(function($event) {
        return [
            'id' => $event['id'],
            'title' => $event['title'],
            'description' => $event['description'],
            'date' => $event['date'],
            'time' => $event['time'],
            'location' => $event['location'],
            'eventType' => $event['event_type'],
            'status' => $event['status'],
            'organizer' => [
                'firstName' => $event['organizer_first_name'],
                'lastName' => $event['organizer_last_name']
            ],
            'maxAttendees' => $event['max_attendees'],
            'registrationDeadline' => $event['registration_deadline']
        ];
    }, $events);

    Response::success(['events' => $formattedEvents]);
}

/**
 * Handle get single event
 */
function handleGetEvent($eventId) {
    $db = Database::getInstance();
    $conn = $db->getConnection();

    $stmt = $conn->prepare("
        SELECT e.*, u.first_name as organizer_first_name, u.last_name as organizer_last_name
        FROM events e
        LEFT JOIN users u ON e.organizer_id = u.id
        WHERE e.id = ?
    ");
    $stmt->execute([$eventId]);
    $event = $stmt->fetch();

    if (!$event) {
        Response::notFound('Event not found');
    }

    // Get attendees
    $attendeeStmt = $conn->prepare("
        SELECT ea.registered_at, u.first_name, u.last_name, u.email
        FROM event_attendees ea
        LEFT JOIN users u ON ea.user_id = u.id
        WHERE ea.event_id = ?
        ORDER BY ea.registered_at ASC
    ");
    $attendeeStmt->execute([$eventId]);
    $attendees = $attendeeStmt->fetchAll();

    $formattedAttendees = array_map(function($attendee) {
        return [
            'registeredAt' => $attendee['registered_at'],
            'user' => [
                'firstName' => $attendee['first_name'],
                'lastName' => $attendee['last_name'],
                'email' => $attendee['email']
            ]
        ];
    }, $attendees);

    Response::success([
        'event' => [
            'id' => $event['id'],
            'title' => $event['title'],
            'description' => $event['description'],
            'date' => $event['date'],
            'time' => $event['time'],
            'location' => $event['location'],
            'eventType' => $event['event_type'],
            'status' => $event['status'],
            'organizer' => [
                'firstName' => $event['organizer_first_name'],
                'lastName' => $event['organizer_last_name']
            ],
            'attendees' => $formattedAttendees,
            'maxAttendees' => $event['max_attendees'],
            'registrationDeadline' => $event['registration_deadline'],
            'createdAt' => $event['created_at']
        ]
    ]);
}

/**
 * Handle create event
 */
function handleCreateEvent() {
    // Validate input
    validateInput([
        'title' => ['required' => true, 'min' => 2, 'max' => 100],
        'description' => ['required' => true, 'min' => 10, 'max' => 1000],
        'date' => ['required' => true, 'type' => 'date'],
        'time' => ['required' => true, 'type' => 'time'],
        'location' => ['required' => true, 'min' => 2],
        'eventType' => ['required' => true, 'enum' => ['meeting', 'social', 'academic', 'cultural', 'sports', 'workshop', 'fundraiser', 'other']],
        'registrationDeadline' => ['required' => true, 'type' => 'date']
    ]);

    $db = Database::getInstance();
    $conn = $db->getConnection();

    $stmt = $conn->prepare("
        INSERT INTO events (
            title, description, date, time, location, event_type, status,
            organizer_id, max_attendees, registration_deadline, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, 'upcoming', ?, ?, ?, NOW())
    ");

    $success = $stmt->execute([
        sanitizeInput($_REQUEST['title']),
        sanitizeInput($_REQUEST['description']),
        sanitizeInput($_REQUEST['date']),
        sanitizeInput($_REQUEST['time']),
        sanitizeInput($_REQUEST['location']),
        sanitizeInput($_REQUEST['eventType']),
        $_REQUEST['user_id'],
        (int)($_REQUEST['maxAttendees'] ?? 0),
        sanitizeInput($_REQUEST['registrationDeadline'])
    ]);

    if (!$success) {
        Response::serverError('Failed to create event');
    }

    $eventId = $conn->lastInsertId();

    // Return created event
    handleGetEvent($eventId);
}

/**
 * Handle register for event
 */
function handleRegisterForEvent($eventId) {
    $db = Database::getInstance();
    $conn = $db->getConnection();

    // Check if event exists and registration is open
    $eventStmt = $conn->prepare("
        SELECT max_attendees, registration_deadline, status
        FROM events
        WHERE id = ?
    ");
    $eventStmt->execute([$eventId]);
    $event = $eventStmt->fetch();

    if (!$event) {
        Response::notFound('Event not found');
    }

    if ($event['registration_deadline'] < date('Y-m-d H:i:s')) {
        Response::error('Registration deadline has passed');
    }

    if ($event['max_attendees'] > 0) {
        // Check current attendees count
        $countStmt = $conn->prepare("
            SELECT COUNT(*) as count
            FROM event_attendees
            WHERE event_id = ?
        ");
        $countStmt->execute([$eventId]);
        $currentCount = $countStmt->fetch()['count'];

        if ($currentCount >= $event['max_attendees']) {
            Response::error('Event is fully booked');
        }
    }

    // Check if already registered
    $checkStmt = $conn->prepare("
        SELECT id FROM event_attendees
        WHERE event_id = ? AND user_id = ?
    ");
    $checkStmt->execute([$eventId, $_REQUEST['user_id']]);
    
    if ($checkStmt->fetch()) {
        Response::error('Already registered for this event');
    }

    // Register for event
    $registerStmt = $conn->prepare("
        INSERT INTO event_attendees (event_id, user_id, registered_at)
        VALUES (?, ?, NOW())
    ");

    $success = $registerStmt->execute([$eventId, $_REQUEST['user_id']]);

    if (!$success) {
        Response::serverError('Failed to register for event');
    }

    Response::success([], 'Successfully registered for event');
}

/**
 * Handle unregister from event
 */
function handleUnregisterFromEvent($eventId) {
    $db = Database::getInstance();
    $conn = $db->getConnection();

    $stmt = $conn->prepare("
        DELETE FROM event_attendees
        WHERE event_id = ? AND user_id = ?
    ");

    $success = $stmt->execute([$eventId, $_REQUEST['user_id']]);

    if (!$success) {
        Response::serverError('Failed to unregister from event');
    }

    Response::success([], 'Successfully unregistered from event');
}
?>
