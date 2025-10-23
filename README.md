# Infinite Logo Slider

An elegant, responsive logo slider that scrolls infinitely from right to left, featuring major media publications.

## Features

- Infinite horizontal scrolling animation (right to left)
- Smooth, seamless loop with no gaps
- Hover to pause animation
- Responsive design for mobile and desktop
- Grayscale to color effect on hover
- 12 premium media logos included
- WordPress compatible

## Included Logos

- Allure
- Business Insider
- Bustle
- Futurism
- Huffington Post
- LA Times
- NBC
- The Atlantic
- Today
- US News
- USA Today
- Yahoo

## Files

1. `logo-slider.html` - Standalone HTML version (ready to use)
2. `logo-slider-wordpress.php` - WordPress integration version
3. 12 logo PNG files (100x100px)

## Usage

### Option 1: Standalone HTML

Simply open `logo-slider.html` in any web browser:

```bash
open logo-slider.html
```

Or deploy it to any web server. All images must be in the same directory as the HTML file.

### Option 2: WordPress Integration

#### Method A: Using Shortcode

1. Copy `logo-slider-wordpress.php` to your theme's directory
2. Create a `logos/` folder in your theme directory
3. Copy all logo PNG files to the `logos/` folder
4. Add this code to your theme's `functions.php`:

```php
require_once get_stylesheet_directory() . '/logo-slider-wordpress.php';
```

5. Use the shortcode in any page or post:

```
[logo_slider]
```

**Shortcode Parameters:**

```
[logo_slider animation_speed="30" show_title="yes" title_text="Featured In"]
```

- `animation_speed` - Animation duration in seconds (default: 30)
- `show_title` - Show/hide title (yes/no, default: yes)
- `title_text` - Custom title text (default: "Featured In")

#### Method B: Direct Template Function

In your theme template files (e.g., `front-page.php`, `page.php`):

```php
<?php
require_once get_stylesheet_directory() . '/logo-slider-wordpress.php';
marz_display_logo_slider(array(
    'animation_speed' => '30',
    'show_title' => 'yes',
    'title_text' => 'As Featured In'
));
?>
```

#### Method C: Plugin Integration

1. Create a new plugin or add to existing plugin
2. Copy the PHP code from `logo-slider-wordpress.php`
3. Update the `$logos_dir` variable to use `plugin_dir_url(__FILE__)`
4. Place logo images in your plugin directory

## Customization

### Adjust Animation Speed

**HTML Version:**
Edit line 58 in `logo-slider.html`:
```css
animation: scroll 30s linear infinite;
```
Change `30s` to your preferred speed (higher = slower)

**WordPress Version:**
Use the shortcode parameter:
```
[logo_slider animation_speed="20"]
```

### Change Colors

**Background Gradient:**
```css
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
```

**Logo Container:**
```css
background: white;  /* Change to your preferred color */
```

### Adjust Spacing

**Logo Margins:**
```css
margin: 0 30px;  /* Increase for more space between logos */
```

### Modify Container Size

**Logo Item Dimensions:**
```css
width: 200px;
height: 120px;
```

## Technical Details

### How It Works

1. **Duplication Method**: The logos are rendered twice in the HTML to create a seamless infinite loop
2. **CSS Animation**: Uses `transform: translateX()` to move the entire track from right to left
3. **50% Rule**: Animation moves exactly 50% (one complete set) before resetting, creating the illusion of infinite scrolling
4. **Hover Pause**: Animation pauses when hovering over the slider
5. **Fade Edges**: Gradient overlays on left and right edges create a smooth fade effect

### Browser Compatibility

- Chrome/Edge: Full support
- Firefox: Full support
- Safari: Full support
- Mobile browsers: Full support
- IE11: Limited support (no blur effects)

## Performance

- Lightweight: Pure CSS animation, no JavaScript required for basic functionality
- GPU Accelerated: Uses `transform` for smooth 60fps animation
- Lazy Loading: WordPress version includes `loading="lazy"` for images
- No Dependencies: Works without jQuery or other libraries

## Responsive Design

- Desktop: Full-size logos (200x120px containers)
- Tablet/Mobile: Smaller logos (150x100px containers)
- Breakpoint: 768px

## File Structure for WordPress Theme

```
your-theme/
├── functions.php (require the slider file)
├── logo-slider-wordpress.php
└── logos/
    ├── ALLURE-logo.png
    ├── BUSINESS-INSIDER-logo.png
    ├── BUSTLE-logo.png
    ├── FUTURISIM-logo.png
    ├── HUFF-POST-logo.png
    ├── LG-TIMES-logo.png
    ├── NBC-logo.png
    ├── THE-ATLANTIC-logo.png
    ├── TODAY-logo.png
    ├── US-NEWS-logo.png
    ├── USA-TODAY-logo.png
    └── YAHOO-logo.png
```

## License

These files are provided for use in your WordPress projects.

## Credits

Logo slider component created for Marz Agency
Images: Various media publication logos (100x100px PNG format)

## Support

For issues or questions, please contact the development team.
