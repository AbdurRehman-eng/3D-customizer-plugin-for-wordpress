# 3D Model Customizer for WordPress

A powerful WordPress plugin that allows users to upload and customize 3D models with real-time material editing, color changes, and screenshot capture. Perfect for showcasing products, architectural visualizations, or any 3D content on your WordPress site.

## 🚀 Features

### 🎨 3D Model Customization
- **Real-time 3D rendering** using Three.js
- **Material customization** (color, metalness, roughness, opacity)
- **Multiple material support** for complex models
- **Lighting controls** (ambient, directional intensity)
- **Camera controls** with orbit controls
- **Screenshot functionality** to save customizations

### 📦 WordPress Integration
- **Seamless post/page integration** with WordPress
- **Customization data storage** in database
- **Admin dashboard** with statistics and management
- **Meta boxes** for easy configuration
- **Shortcode support** for flexible placement
- **Widget support** for sidebar integration

### 🛠️ Admin Features
- **3D model upload** with preview
- **Post/page meta boxes** for easy configuration
- **Settings page** with comprehensive options
- **Dashboard statistics** and usage tracking
- **Customization management** system

### 📱 User Experience
- **Responsive design** for mobile and desktop
- **Modal interface** for immersive customization
- **Real-time preview** of changes
- **Intuitive controls** for easy navigation
- **Customization summary** before saving

## 📋 Requirements

- **WordPress** 5.0 or higher
- **PHP** 7.4 or higher
- **Modern web browser** with WebGL support
- **File upload permissions** for 3D model uploads

## 🛠️ Installation

### Method 1: Manual Installation

1. **Download the plugin files**
   ```bash
   # Clone or download the plugin files
   git clone [repository-url]
   # or download the ZIP file
   ```

2. **Upload to WordPress**
   - Extract the plugin files
   - Upload the `3d-customizer-wordpress` folder to `/wp-content/plugins/`
   - Or upload via WordPress admin: Plugins → Add New → Upload Plugin

3. **Activate the plugin**
   - Go to WordPress admin: Plugins → Installed Plugins
   - Find "3D Model Customizer" and click "Activate"

### Method 2: Development Installation

1. **Clone the repository**
   ```bash
   git clone [repository-url] /path/to/wordpress/wp-content/plugins/3d-customizer-wordpress
   ```

2. **Set up development environment**
   ```bash
   cd /path/to/wordpress/wp-content/plugins/3d-customizer-wordpress
   # The plugin is ready to use
   ```

## ⚙️ Configuration

### 1. Plugin Settings

1. Go to **3D Customizer → Settings** in WordPress admin
2. Configure the following options:
   - **Enable 3D Customizer**: Global on/off switch
   - **Maximum File Size**: Limit for 3D model uploads (default: 50MB)
   - **Allowed File Types**: Supported formats (GLB, GLTF, OBJ, FBX, STL, PLY)
   - **Default Background Color**: 3D viewer background
   - **Default Lighting**: Scene lighting type
   - **Camera Position**: Default camera coordinates

### 2. Post/Page Setup

1. **Create or edit a WordPress post/page**
2. **Scroll down to the "3D Customizer Settings" meta box**
3. **Enable 3D Customizer** for the post/page
4. **Upload a 3D model** or provide a model URL
5. **Configure post-specific settings**:
   - Customization price (additional cost)
   - Maximum customizations per order
6. **Save the post/page**

### 3. Using Shortcodes

You can also use shortcodes to display 3D customizers anywhere:

```php
[3d_customizer model_url="https://example.com/model.glb" width="100%" height="400px"]
```

### 4. Using Widgets

Add the 3D Customizer widget to your sidebar:
1. Go to **Appearance → Widgets**
2. Find "3D Customizer Widget"
3. Add it to your desired sidebar
4. Configure the widget settings

## 🧪 Testing Guide

### Prerequisites

1. **Install WordPress** (local or live server)
2. **Activate the 3D Customizer plugin**
3. **Have a 3D model file ready** (GLB, GLTF, OBJ, or FBX format)

### Step-by-Step Testing

#### 1. Basic Installation Test

```bash
# Check if plugin files are in place
ls -la /path/to/wordpress/wp-content/plugins/3d-customizer-wordpress/

# Verify main plugin file exists
cat /path/to/wordpress/wp-content/plugins/3d-customizer-wordpress/3d-customizer.php
```

#### 2. Admin Interface Test

1. **Login to WordPress admin**
2. **Check for 3D Customizer menu** in the sidebar
3. **Visit 3D Customizer → Dashboard**
   - Verify statistics are displayed
   - Check quick action buttons work
4. **Visit 3D Customizer → Settings**
   - Test saving settings
   - Verify form validation

#### 3. Post Configuration Test

1. **Create a test post**
   ```php
   // In WordPress admin: Posts → Add New
   // Set post title: "Test 3D Post"
   // Set post content: "This is a test post with 3D customizer"
   ```

2. **Configure 3D customizer settings**
   - Enable 3D customizer checkbox
   - Upload a test 3D model
   - Set customization price: $10
   - Set max customizations: 5

3. **Save and verify**
   - Check that settings are saved
   - Verify 3D model preview loads

#### 4. Frontend Functionality Test

1. **Visit the post page**
   ```bash
   # Get the post URL
   # Usually: https://yoursite.com/test-3d-post/
   ```

2. **Test 3D customizer button**
   - Verify button appears
   - Click to open modal
   - Check modal loads properly

3. **Test 3D viewer**
   - Verify 3D model loads
   - Test mouse/touch controls
   - Check camera reset button

4. **Test customization controls**
   - Change material colors
   - Adjust metalness/roughness sliders
   - Modify lighting intensity
   - Test material selection (if multiple materials)

5. **Test screenshot functionality**
   - Click "Take Screenshot"
   - Verify screenshot is saved
   - Check screenshot appears in customization summary

6. **Test customization application**
   - Click "Apply Customization"
   - Verify modal closes
   - Check customization summary appears
   - Verify hidden fields are populated

#### 5. AJAX Functionality Test

1. **Test model upload**
   ```javascript
   // In browser console
   // Check for AJAX requests when uploading models
   ```

2. **Test customization saving**
   ```javascript
   // Monitor network tab for AJAX calls
   // Verify responses are successful
   ```

#### 6. Error Handling Test

1. **Test invalid file uploads**
   - Try uploading unsupported file types
   - Try uploading files larger than limit
   - Verify error messages appear

2. **Test missing 3D model**
   - Disable 3D customizer without model
   - Verify appropriate error handling

3. **Test JavaScript errors**
   - Open browser console
   - Check for any JavaScript errors
   - Verify graceful degradation

### Performance Testing

#### 1. Load Testing

```bash
# Test with different model sizes
# Small model (< 1MB)
# Medium model (1-10MB)
# Large model (10-50MB)
```

#### 2. Browser Compatibility

Test in different browsers:
- **Chrome** (recommended)
- **Firefox**
- **Safari**
- **Edge**

#### 3. Mobile Testing

Test on mobile devices:
- **iOS Safari**
- **Android Chrome**
- **Touch controls**
- **Responsive design**

## 🚀 Deployment

### Local Development

1. **Set up local WordPress environment**
   ```bash
   # Using XAMPP, MAMP, or similar
   # Or use Docker with WordPress
   docker run -d --name wordpress -p 8080:80 wordpress
   ```

2. **Install plugin**
   ```bash
   # Copy plugin to wp-content/plugins/
   cp -r 3d-customizer-wordpress /path/to/wordpress/wp-content/plugins/
   ```

3. **Activate and test**
   - Go to WordPress admin
   - Activate the plugin
   - Follow testing guide above

### Production Deployment

1. **Upload plugin files**
   ```bash
   # Upload via FTP/SFTP
   scp -r 3d-customizer-wordpress user@yourserver.com:/path/to/wordpress/wp-content/plugins/
   
   # Or upload via WordPress admin
   # Plugins → Add New → Upload Plugin
   ```

2. **Configure server settings**
   ```apache
   # Add to .htaccess for better file upload handling
   <IfModule mod_php7.c>
       php_value upload_max_filesize 50M
       php_value post_max_size 50M
       php_value max_execution_time 300
       php_value max_input_time 300
   </IfModule>
   ```

3. **Set file permissions**
   ```bash
   # Ensure upload directory is writable
   chmod 755 /path/to/wordpress/wp-content/uploads/3d-models/
   chown www-data:www-data /path/to/wordpress/wp-content/uploads/3d-models/
   ```

4. **Test thoroughly**
   - Follow the testing guide
   - Check all functionality works
   - Verify file uploads work
   - Test on different devices

### Cloud Deployment

#### AWS/EC2
```bash
# Deploy to EC2 instance
ssh -i your-key.pem ec2-user@your-instance.com
cd /var/www/html/wp-content/plugins/
git clone [repository-url] 3d-customizer-wordpress
```

#### DigitalOcean
```bash
# Deploy to DigitalOcean droplet
ssh root@your-droplet.com
cd /var/www/html/wp-content/plugins/
wget [plugin-zip-url]
unzip 3d-customizer-wordpress.zip
```

#### Shared Hosting
1. **Upload via cPanel File Manager**
2. **Extract plugin files**
3. **Activate via WordPress admin**

## 🔧 Troubleshooting

### Common Issues

#### 1. 3D Models Not Loading

**Symptoms**: Model doesn't appear in viewer
**Solutions**:
- Check file format is supported
- Verify file size is within limits
- Check browser console for errors
- Ensure model file is not corrupted
- Verify file permissions on server

#### 2. Customization Not Saving

**Symptoms**: Changes don't persist
**Solutions**:
- Check AJAX is working
- Verify nonce is valid
- Check user permissions
- Monitor browser console for errors
- Check database permissions

#### 3. Performance Issues

**Symptoms**: Slow loading or laggy controls
**Solutions**:
- Optimize 3D model (reduce polygons)
- Use compressed formats (GLB instead of OBJ)
- Check server resources
- Consider CDN for model files
- Enable caching

#### 4. Mobile Issues

**Symptoms**: Controls not working on mobile
**Solutions**:
- Test touch controls
- Check viewport settings
- Verify responsive CSS
- Test in different mobile browsers
- Check for JavaScript errors

### Debug Mode

Enable WordPress debug mode for troubleshooting:

```php
// In wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

Check debug logs:
```bash
tail -f /path/to/wordpress/wp-content/debug.log
```

### Support

For additional support:
1. Check the troubleshooting section in plugin settings
2. Review browser console for errors
3. Check WordPress debug logs
4. Verify all requirements are met
5. Test with different 3D models

## 📁 File Structure

```
3d-customizer-wordpress/
├── 3d-customizer.php              # Main plugin file
├── includes/                       # PHP classes
│   ├── class-3d-customizer.php
│   ├── class-3d-customizer-admin.php
│   ├── class-3d-customizer-frontend.php
│   └── class-3d-customizer-ajax.php
├── admin/                         # Admin templates
│   ├── admin-page.php
│   └── settings-page.php
├── assets/                        # Frontend assets
│   ├── js/
│   │   └── 3d-customizer.js
│   └── css/
│       └── 3d-customizer.css
└── README.md                      # This file
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This plugin is licensed under the GPL v2 or later.

## 🆘 Support

For support and questions:
- Create an issue on GitHub
- Check the troubleshooting section
- Review the WordPress documentation

---

**Happy 3D Customizing! 🎨✨** 