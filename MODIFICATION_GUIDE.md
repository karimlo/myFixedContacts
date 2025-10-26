# Plugin Modification Guide

This guide explains how to request modifications to the My Fixed Contacts plugin and how to update it with new features.

## How to Request Modifications

When you want to modify the plugin, simply tell me what you want to change. For example:

- "Change the icon color from purple to blue"
- "Add a new setting to control icon size"
- "Add animation effects to the icons"
- "Change the icon shape from circle to square"
- "Add a new contact type"

## How to Update the Plugin

### Option 1: Update Individual Files (Recommended)

Instead of replacing the entire plugin, I can provide you with just the modified files. Here's how:

1. **I'll provide you with the specific file(s) that changed**
   - For example: `assets/css/frontend.css` or `includes/class-admin.php`

2. **You'll upload just those files to your server**
   - Use FTP or File Manager
   - Navigate to `/wp-content/plugins/my-fixed-contacts/`
   - Replace only the files I provide

3. **No need to deactivate/reactivate the plugin**
   - Changes take effect immediately
   - Your settings are preserved

### Option 2: Replace Entire Plugin (If Major Changes)

If there are significant structural changes:

1. Go to WordPress Admin → Plugins
2. Click "Deactivate" on My Fixed Contacts
3. Click "Delete"
4. Upload the new zip file
5. Activate the plugin
6. Your settings will be preserved

## File Structure Reference

Here's the plugin structure so you know which files to update:

```
my-fixed-contacts/
├── my-fixed-contacts.php          (Main plugin file)
├── includes/
│   ├── class-admin.php            (Admin settings page)
│   ├── class-frontend.php         (Frontend display)
│   └── class-icons.php            (Icon library)
├── templates/
│   ├── admin-settings.php         (Admin interface HTML)
│   └── frontend-contacts.php      (Frontend HTML)
├── assets/
│   ├── css/
│   │   ├── admin.css              (Admin styling)
│   │   └── frontend.css           (Frontend styling)
│   └── js/
│       ├── admin.js               (Admin functionality)
│       └── frontend.js            (Frontend functionality)
└── README.md, SETUP_GUIDE.md, etc.
```

## Common Modifications

### Change Icon Colors

**File to modify**: `assets/css/frontend.css`

Find this section:
```css
.mfc-contact-link {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
```

Change the hex colors to your preferred colors.

### Change Icon Size

**File to modify**: `assets/css/frontend.css`

Find this section:
```css
.mfc-contact-link {
    width: 50px;
    height: 50px;
    font-size: 24px;
}
```

Adjust the width, height, and font-size values.

### Add New Settings

**Files to modify**:
- `includes/class-admin.php` (add setting registration)
- `templates/admin-settings.php` (add form field)
- `includes/class-frontend.php` (use the setting)

### Change Icon Shape

**File to modify**: `assets/css/frontend.css`

Find this section:
```css
.mfc-contact-link {
    border-radius: 50%;  /* This makes it circular */
}
```

Change `50%` to `0` for square, or `10px` for rounded square.

## Version Control

The plugin uses semantic versioning:
- **Major version** (1.x.x): Large structural changes
- **Minor version** (x.1.x): New features
- **Patch version** (x.x.1): Bug fixes

When I make modifications, I'll update the version number in:
- `my-fixed-contacts.php` (line 6)
- `README.md`

## Backup Your Settings

Before updating, your settings are automatically backed up in the WordPress database. They won't be lost when you update files.

## How to Revert Changes

If you want to go back to the original version:

1. Download the original `my-fixed-contacts.zip`
2. Replace the modified files with the original files
3. Your settings will remain unchanged

## Getting Help

If you need help with modifications:

1. Tell me exactly what you want to change
2. I'll provide the modified file(s)
3. I'll give you clear instructions on which files to update
4. I'll explain what changed and why

## Example Modification Request

**You say**: "I want to change the icon color to red and make them bigger"

**I provide**:
- Updated `assets/css/frontend.css` file
- Instructions: "Replace the frontend.css file in your plugin"
- Explanation: "Changed gradient colors to red shades and increased size from 50px to 60px"

**You do**:
1. Download the new `frontend.css` file
2. Use FTP to upload it to `/wp-content/plugins/my-fixed-contacts/assets/css/`
3. Refresh your website to see the changes

That's it! No need to deactivate or reactivate the plugin.

## Tips for Smooth Updates

✓ Always backup your website before updating  
✓ Test changes on a staging site first if possible  
✓ Keep track of which files you've modified  
✓ Don't modify files you don't need to  
✓ Clear your browser cache (Ctrl+F5) after updating  

## Questions?

Just ask! I can help you with:
- Explaining what each file does
- Suggesting modifications
- Providing updated files
- Troubleshooting issues
- Adding new features

---

**Ready to modify your plugin? Just let me know what you want to change!**

