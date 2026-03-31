# KIMBUSA Static Website

This is a **complete static HTML version** of the KIMBUSA website ready for deployment to GitHub Pages or any static hosting service.

## 🌟 Features

### **Homepage** (`index.html`)
- **Animated hero section** with impressive text animations
- **Static statistics** display (150+ members, 120+ active, 5 events, 8 leadership)
- **Modern design** with gradient effects and smooth transitions
- **Responsive layout** for all devices

### **About Page** (`about.html`)
- **Kigezi region map** with district information and images
- **Association history** and foundation
- **Vision, mission & objectives**
- **All 6 districts** with individual images and descriptions

### **Membership Page** (`membership.html`)
- **Official registration information** - no self-registration form
- **Contact details** for membership inquiries
- **Registration requirements** and process
- **Professional presentation** with call-to-action

### **Contact Page** (`contact.html`)
- **Multiple contact methods** - email, phone, location
- **Contact form** for inquiries
- **Office hours** and availability
- **FAQ section** with common questions

### **Events Page** (`events.html`)
- **Events calendar** with upcoming and past events
- **Event details** and descriptions
- **Event types** - meetings, cultural, educational, sports
- **Interactive navigation** with filtering

### **Leadership Page** (`leadership.html`)
- **Leadership team** profiles
- **Role descriptions** and responsibilities
- **Contact information** for leaders
- **Professional presentation** with executive committee

### **Constitution Page** (`constitution.html`)
- **Complete constitution** document with interactive sections
- **Membership requirements** and rights
- **Leadership structure** and meeting guidelines
- **Financial management** and transparency

## 📧 Contact Information

**Primary Email:** `kigezimuststudents@gmail.com`
**Phone:** `+256 75X XXX XXX`
**Location:** MUST Campus, Mbarara
**Website:** `www.kimbusa.org`

## 🎨 Design Features

### **Visual Effects**
- **Text animations** - gradient flows, glowing effects
- **Hover interactions** - scale transforms, shadows
- **Smooth transitions** - cubic-bezier easing
- **Responsive design** - mobile-first approach

### **Color Scheme**
- **Primary Blue:** `#1e3c72` and `#2a5298`
- **Accent Yellow:** `#FFD700`
- **Neutral Grays:** Professional contrast
- **Gradient Backgrounds:** Modern depth

### **Typography**
- **Font Family:** Inter (Google Fonts)
- **Font Weights:** 300-800 for hierarchy
- **Text Colors:** High contrast for readability
- **Responsive Sizing:** Optimized for all screens

## 🗺 Kigezi Region Coverage

KIMBUSA represents students from all six districts of Kigezi region:

- **Kabale** - The "Switzerland of Africa"
- **Rukungiri** - Home to beautiful landscapes
- **Kisoro** - Gateway to Virunga Mountains
- **Kanungu** - Home to Bwindi National Park
- **Rubanda** - Rich in cultural heritage
- **Rukiga** - The newest district in our region

## 🚀 Deployment

### **GitHub Pages (Recommended)**
1. **Create GitHub Repository**
   ```bash
   git clone your-repo-url
   cd your-repo-name
   cp -r /path/to/kimbusa-static/* .
   git add .
   git commit -m "Add KIMBUSA static website"
   git push origin main
   ```

2. **Enable GitHub Pages**
   - Go to repository settings → Pages
   - Source: Deploy from branch
   - Branch: `main`
   - Save changes

3. **Your Site Goes Live**
   - URL: `https://username.github.io/repository-name`
   - Automatic deployment on push

### **Other Static Hosting**
- **Netlify:** Drag and drop deployment
- **Vercel:** Git integration
- **Firebase Hosting:** Free static hosting
- **Surge.sh:** Simple command-line deployment

## 📱 Browser Support

- **Modern Browsers:** Chrome, Firefox, Safari, Edge
- **Mobile Responsive:** Works on all devices
- **Touch Friendly:** Optimized for mobile interactions
- **Progressive Enhancement:** Works without JavaScript

## 🔧 Technical Stack

### **Frontend**
- **HTML5** Semantic markup
- **CSS3** Modern features and animations
- **JavaScript ES6+** Interactive features
- **Font Awesome 6** Icon library

### **Performance**
- **Optimized Images:** Compressed and properly sized
- **Minified CSS:** Efficient loading
- **Lazy Loading:** Images load as needed
- **Smooth Animations:** GPU-accelerated

## 📄 Assets

### **Images**
- **Kigezi Map:** Regional coverage visualization
- **District Images:** All six districts represented (.jfif format)
- **Leadership Photos:** Professional headshots
- **Logo:** High-quality transparent PNG

### **Icons**
- **Font Awesome 6:** Comprehensive icon set
- **Custom Icons:** Branded elements
- **SVG Support:** Scalable graphics
- **Retina Ready:** High-DPI displays

## 🎯 Purpose

This static website serves as:
- **Official presence** for KIMBUSA association
- **Information hub** for members and prospects
- **Recruitment tool** for new members
- **Communication channel** for announcements
- **Cultural showcase** for Kigezi heritage

## 📞 Support

For any questions or support regarding this website:
- **Email:** `kigezimuststudents@gmail.com`
- **Developer:** AMPFREY TUKWASIBWE
- **Role:** KIMBUSA IT Specialist & Leadership

---

**KIMBUSA - Kigezi Mbarara University Students Association**  
*"OKUKWATANISA N'ENTUNGUKA"* (Unity and Development)

## 📁 Project Structure

```
KIMBUSA/
├── index.html              # Homepage
├── about.html              # About page
├── membership.html         # Membership information
├── leadership.html         # Leadership team
├── constitution.html       # Constitution document
├── events.html             # Events and activities
├── contact.html            # Contact information
├── styles.css              # Main stylesheet (common styles)
├── about.css               # About page specific styles
├── membership.css          # Membership page specific styles
├── leadership.css          # Leadership page specific styles
├── constitution.css        # Constitution page specific styles
├── events.css              # Events page specific styles
├── contact.css             # Contact page specific styles
├── script.js               # JavaScript functionality
├── KIMBUSA_Constitution.md # Constitution document
├── README.md               # Project documentation
└── assets/                 # Images and media files
    ├── logo.png
    ├── hero-image.jpg
    ├── about-image.jpg
    ├── [other images]
    └── README.md            # Assets documentation
```

## 🚀 Getting Started

1. **Download the Files**: Clone or download all files to your local machine
2. **Open in Browser**: Open `index.html` in your preferred web browser
3. **Navigate**: Use the navigation menu to explore different sections

### Local Development
For development purposes, you can use a local server:
```bash
# Using Python
python -m http.server 8000

# Using Node.js
npx serve .

# Using Live Server (VS Code extension)
Right-click on index.html and select "Open with Live Server"
```

## 📱 Responsive Breakpoints

- **Mobile**: 320px - 768px
- **Tablet**: 768px - 1024px
- **Desktop**: 1024px+

## 🎨 Design System

### Colors
- **Primary Green**: #2E7D32
- **Primary Blue**: #1565C0
- **Accent Yellow**: #FFD700
- **Black**: #000000
- **White**: #FFFFFF
- **Light Gray**: #F5F5F5
- **Medium Gray**: #757575
- **Dark Gray**: #424242

### Typography
- **Headings**: Inter, 700 weight
- **Body**: Inter, 400 weight
- **Buttons**: Inter, 600 weight

### Components
- **Buttons**: Primary, secondary, outline styles
- **Cards**: Event cards, leadership cards, membership cards
- **Forms**: Contact forms, registration forms
- **Navigation**: Responsive navbar with mobile menu
- **Modals**: Registration and information modals

## 🔧 Customization

### Logo and Branding
Replace placeholder assets in the `assets/` folder:
- `logo.png` - Association logo
- `hero-image.jpg` - Homepage hero image
- `leader-placeholder.jpg` - Leadership team photos

### Contact Information
Update contact details in the following files:
- `index.html` - Footer and contact preview
- `contact.html` - Complete contact page
- `leadership.html` - Leadership contact information

### Content
All content is based on the official KIMBUSA constitution. Update as needed:
- Event dates and information
- Leadership names and photos
- Contact details and office hours
- Social media links

### Color Customization
Colors are defined using CSS Variables in `styles.css`:
```css
:root {
    --primary-green: #2E7D32;
    --primary-blue: #1565C0;
    --accent-yellow: #FFD700;
    --black: #000000;
    --white: #FFFFFF;
    /* ... other variables */
}
```

## 🌐 Browser Support

- **Chrome**: 60+
- **Firefox**: 55+
- **Safari**: 12+
- **Edge**: 79+
- **Mobile Browsers**: iOS Safari 12+, Chrome Mobile 60+

## 📋 Features Checklist

### ✅ Completed Features
- [x] Responsive design for all screen sizes
- [x] Navigation with mobile menu
- [x] Homepage with hero section
- [x] About page with vision/mission
- [x] Membership categories and application
- [x] Leadership team display
- [x] Complete constitution document
- [x] Events calendar and registration
- [x] Contact forms and information
- [x] Social media integration
- [x] Search functionality
- [x] Interactive elements and animations
- [x] Accessibility features
- [x] Independent page CSS files
- [x] Official KIMBUSA color scheme

### 🔄 Future Enhancements
- [ ] Member login system
- [ ] Online payment integration
- [ ] Event ticketing system
- [ ] Member directory
- [ ] Blog/news section
- [ ] Photo gallery system
- [ ] Document management
- [ ] Email notification system

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📞 Support

For questions or support regarding the website:
- **Email**: info@kimbusa.org
- **Phone**: +256 75X XXX XXX
- **Office**: KIMBUSA Office, MUST Campus

## 📄 License

This project is the official website of KIMBUSA and is proprietary to the association.

## 🙏 Acknowledgments

- Built based on the official KIMBUSA constitution
- Designed for the Kigezi student community at MUST
- Developed with modern web standards and best practices
- Uses official KIMBUSA color scheme and branding

---

**KIMBUSA - Kigezi Mbarara University Students Association**  
*"OKUKWATANISA N'ENTUNGUKA"* (Unity and Development)
