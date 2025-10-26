# My Fixed Contacts - WordPress Plugin

A WordPress plugin that displays fixed icons on the side of the page for easy access to social media, email, and phone contact options.

## Features

- **Fixed Icon Display**: Display contact icons fixed on the left or right side of the page
- **Icon Picker**: Choose from 40+ Font Awesome icons
- **Multiple Contact Types**: Support for URLs, email addresses, and phone numbers
- **Customizable Position**: Place icons on the left or right side of the page
- **Distance Control**: Set the distance from the edge of the page in pixels
- **Vertical Centering**: Icons are automatically centered vertically on the page
- **Responsive Design**: Works perfectly on mobile, tablet, and desktop devices
- **Easy Settings**: Simple admin interface to manage all contact links

## Installation

1. Download the plugin zip file
2. Go to your WordPress admin dashboard
3. Navigate to **Plugins > Add New**
4. Click **Upload Plugin**
5. Select the `my-fixed-contacts.zip` file
6. Click **Install Now**
7. Click **Activate Plugin**

## Usage

### Adding Contact Links

1. Go to **Fixed Contacts** in the WordPress admin menu
2. Click **Add Contact Link**
3. Fill in the following fields:
   - **Label**: The name of the contact (e.g., "Facebook", "Email")
   - **Icon**: Click "Select Icon" to choose from the icon library
   - **Type**: Choose between URL, Email, or Phone
   - **Value**: Enter the URL, email address, or phone number

### Configuring Display Settings

1. Go to **Fixed Contacts** in the WordPress admin menu
2. Under **Display Settings**:
   - **Position**: Choose whether icons appear on the left or right side
   - **Distance from Edge**: Enter the number of pixels from the edge

3. Click **Save Changes**

## Icon Library

The plugin uses Font Awesome 6.4.0 icons. Available categories include:

- **Social Media**: Facebook, Twitter, Instagram, LinkedIn, YouTube, TikTok, Pinterest, Snapchat, WhatsApp, Telegram, Viber, Reddit, GitHub, GitLab, Discord, Slack, Skype, Twitch
- **Contact**: Email, Phone, Mobile, SMS
- **General**: Link, Globe, Home, User, Heart, Star, Bell, Calendar, Clock, Location, Search, Shopping Cart, Download, Upload, Share, Print, Settings, Info, Question, Warning, Check, Close, Arrows

## Customization

### Styling

You can customize the appearance by adding CSS to your theme's custom CSS section:

```css
/* Change icon colors */
.mfc-contact-link {
    background: linear-gradient(135deg, #your-color-1 0%, #your-color-2 100%);
}

/* Change icon size */
.mfc-contact-link {
    width: 60px;
    height: 60px;
    font-size: 28px;
}

/* Change hover effect */
.mfc-contact-link:hover {
    transform: scale(1.2);
}
```

## Requirements

- WordPress 5.0 or higher
- PHP 7.2 or higher
- jQuery (included with WordPress)

## Support

For issues or feature requests, please contact the plugin author.

## License

This plugin is licensed under the GPL v2 or later.

