# My Fixed Contacts - Setup Guide

## Quick Start

### Step 1: Install the Plugin

1. Download `my-fixed-contacts.zip`
2. Log in to your WordPress admin dashboard
3. Go to **Plugins** → **Add New**
4. Click **Upload Plugin**
5. Select the `my-fixed-contacts.zip` file
6. Click **Install Now**
7. Click **Activate Plugin**

### Step 2: Access Plugin Settings

1. In the WordPress admin menu, click **Fixed Contacts**
2. You'll see the plugin settings page

## Configuration

### Display Settings

**Position**: Choose where the icons appear
- **Right**: Icons appear on the right side of the page
- **Left**: Icons appear on the left side of the page

**Distance from Edge**: Enter the number of pixels from the edge
- Default: 20px
- Example: Enter 30 for 30 pixels from the edge

### Adding Contact Links

1. Click **Add Contact Link**
2. Fill in the fields:

   **Label**: The name of the contact
   - Examples: "Facebook", "Email", "Call Us", "WhatsApp"
   
   **Icon**: Click "Select Icon" to open the icon picker
   - Search for icons by name
   - Click an icon to select it
   - The preview will show the selected icon
   
   **Type**: Choose the link type
   - **URL**: For website links, social media profiles
   - **Email**: For email addresses
   - **Phone**: For phone numbers
   
   **Value**: Enter the actual link/contact
   - URL example: `https://facebook.com/yourpage`
   - Email example: `contact@example.com`
   - Phone example: `+1-555-123-4567` or `5551234567`

3. Click **Save Changes**

## Examples

### Example 1: Social Media Links

**Contact 1:**
- Label: Facebook
- Icon: Facebook (fab fa-facebook)
- Type: URL
- Value: https://facebook.com/yourpage

**Contact 2:**
- Label: Instagram
- Icon: Instagram (fab fa-instagram)
- Type: URL
- Value: https://instagram.com/yourprofile

### Example 2: Contact Information

**Contact 1:**
- Label: Email
- Icon: Email (fas fa-envelope)
- Type: Email
- Value: contact@example.com

**Contact 2:**
- Label: Call Us
- Icon: Phone (fas fa-phone)
- Type: Phone
- Value: +1-555-123-4567

**Contact 3:**
- Label: WhatsApp
- Icon: WhatsApp (fab fa-whatsapp)
- Type: URL
- Value: https://wa.me/15551234567

## Icon Picker Guide

The icon picker displays Font Awesome 6.4.0 icons organized by category:

### Social Media Icons
- Facebook, Twitter, Instagram, LinkedIn, YouTube, TikTok
- Pinterest, Snapchat, WhatsApp, Telegram, Viber, Reddit
- GitHub, GitLab, Discord, Slack, Skype, Twitch

### Contact Icons
- Email (fas fa-envelope)
- Phone (fas fa-phone)
- Mobile (fas fa-mobile-alt)
- SMS (fas fa-sms)

### General Icons
- Link, Globe, Home, User, Heart, Star
- Bell, Calendar, Clock, Location, Search
- Shopping Cart, Download, Upload, Share, Print
- Settings, Info, Question, Warning, Check, Close
- Arrows (Up, Down, Left, Right)

**Search Tip**: Type in the search box to filter icons by name

## Frontend Display

Once configured, the icons will appear:
- **Fixed Position**: Icons stay in place as you scroll
- **Vertical Centering**: Icons are centered vertically on the page
- **Responsive**: Icons adjust size on mobile devices
- **Hover Effects**: Icons scale up and change color on hover
- **Click Behavior**:
  - URL links open in a new tab
  - Email links open the default email client
  - Phone links trigger the phone dialer on mobile devices

## Customization

### Change Icon Colors

Add this to your theme's custom CSS (Appearance → Customize → Additional CSS):

```css
.mfc-contact-link {
    background: linear-gradient(135deg, #FF6B6B 0%, #FF8E72 100%);
}

.mfc-contact-link:hover {
    background: linear-gradient(135deg, #FF8E72 0%, #FF6B6B 100%);
}
```

### Change Icon Size

```css
.mfc-contact-link {
    width: 60px;
    height: 60px;
    font-size: 28px;
}
```

### Change Spacing Between Icons

```css
.mfc-contacts-container {
    gap: 20px;
}
```

### Remove Hover Animation

```css
.mfc-contact-link:hover {
    transform: none;
}
```

## Troubleshooting

**Icons not showing?**
- Make sure you've added at least one contact link
- Check that all required fields are filled in
- Verify the plugin is activated

**Icons in wrong position?**
- Check the Position setting (Left/Right)
- Adjust the Distance from Edge value
- Clear your browser cache

**Links not working?**
- For URLs: Make sure to include `https://` or `http://`
- For emails: Use the format `email@example.com`
- For phone: Use the format `+1-555-123-4567`

**Icons look different on mobile?**
- This is normal - icons scale down on smaller screens
- You can customize mobile sizes with CSS media queries

## Support

For issues or questions, please refer to the README.md file or contact the plugin author.

## Version

Current Version: 1.0.0

