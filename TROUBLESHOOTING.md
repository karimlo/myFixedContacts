# My Fixed Contacts - Troubleshooting Guide

## Icons and Links Not Showing on Site

If your contact icons are not appearing on your website, follow these steps:

### Step 1: Verify Plugin is Activated
1. Go to WordPress Admin → Plugins
2. Look for "My Fixed Contacts"
3. Make sure it says "Deactivate" (not "Activate")
4. If it says "Activate", click it to activate the plugin

### Step 2: Add Contact Links
1. Go to WordPress Admin → Fixed Contacts
2. Click "Add Contact Link" button
3. Fill in the form:
   - **Label**: Name of the contact (e.g., "Facebook")
   - **Icon**: Click "Select Icon" and choose an icon
   - **Type**: Choose URL, Email, or Phone
   - **Value**: Enter the URL, email, or phone number
4. Click "Save Changes" button at the bottom

### Step 3: Configure Display Settings
1. In the Fixed Contacts settings page, scroll to "Display Settings"
2. Choose **Position**: Left or Right
3. Set **Distance from Edge**: How many pixels from the edge (e.g., 20)
4. Click "Save Changes"

### Step 4: Check Your Website
1. Visit your website (not in admin)
2. Look for the icons on the left or right side of the page
3. They should be vertically centered
4. Try clicking on them to test the links

---

## Common Issues and Solutions

### Issue: Icons appear but links don't work

**Solution:**
- Make sure you entered the correct URL/email/phone
- For URLs, include `https://` (e.g., `https://facebook.com/yourpage`)
- For emails, just enter the email address (e.g., `contact@example.com`)
- For phone, use international format (e.g., `+1-555-123-4567`)

### Issue: Icons don't appear at all

**Solution:**
1. Check if you added any contacts:
   - Go to Fixed Contacts settings
   - Make sure you have at least one contact added
   - If not, click "Add Contact Link" and add one

2. Check if Font Awesome is loading:
   - Open your website in a browser
   - Right-click → Inspect (or press F12)
   - Look for errors in the Console tab
   - Check if Font Awesome CSS is loaded

3. Check if the plugin is active:
   - Go to Plugins page
   - Make sure "My Fixed Contacts" shows "Deactivate"

### Issue: Icons appear but in wrong position

**Solution:**
- Go to Fixed Contacts settings
- Check the "Position" setting (Left or Right)
- Adjust "Distance from Edge" value
- Click "Save Changes"
- Refresh your website

### Issue: Icons appear but are not centered vertically

**Solution:**
- This is usually automatic
- Try refreshing the page (Ctrl+F5 or Cmd+Shift+R)
- Check browser console for JavaScript errors
- Make sure jQuery is loaded on your site

### Issue: Icons are too small or too large

**Solution:**
- The plugin automatically sizes icons based on screen size
- Desktop: 50px
- Tablet: 45px
- Mobile: 40px
- To customize, add CSS to your theme's custom CSS section

---

## Testing Your Setup

### Test 1: Verify Plugin Files
1. Go to WordPress Admin → Plugins
2. Look for "My Fixed Contacts"
3. It should show version 1.0.0

### Test 2: Add a Test Contact
1. Go to Fixed Contacts settings
2. Click "Add Contact Link"
3. Fill in:
   - Label: "Test"
   - Icon: Select any icon
   - Type: URL
   - Value: https://google.com
4. Click "Save Changes"
5. Visit your website
6. Click the icon - it should open Google

### Test 3: Test Different Types
1. Add an Email contact:
   - Type: Email
   - Value: test@example.com
   - Click it - should open email client

2. Add a Phone contact:
   - Type: Phone
   - Value: +1-555-123-4567
   - On mobile, should trigger phone dialer

---

## Browser Console Debugging

If icons still don't show:

1. Open your website
2. Press F12 (or right-click → Inspect)
3. Go to "Console" tab
4. Look for any red error messages
5. Common errors:
   - "jQuery is not defined" - jQuery not loaded
   - "Font Awesome not found" - CSS not loading
   - "mfc_contacts is empty" - No contacts added

---

## Still Having Issues?

1. **Deactivate and reactivate the plugin:**
   - Go to Plugins
   - Click "Deactivate" on My Fixed Contacts
   - Wait a few seconds
   - Click "Activate"

2. **Clear your browser cache:**
   - Press Ctrl+Shift+Delete (or Cmd+Shift+Delete on Mac)
   - Clear cached images and files
   - Refresh your website

3. **Check WordPress version:**
   - Go to Dashboard
   - Check WordPress version (should be 5.0 or higher)

4. **Check PHP version:**
   - Contact your hosting provider
   - PHP should be 7.2 or higher

---

## Quick Checklist

- [ ] Plugin is activated
- [ ] At least one contact is added
- [ ] Contact has label, icon, type, and value
- [ ] "Save Changes" button was clicked
- [ ] Website is refreshed (Ctrl+F5)
- [ ] Icons are visible on the website
- [ ] Icons are clickable
- [ ] Links work correctly

If all items are checked and icons still don't show, contact your hosting provider or WordPress support.

