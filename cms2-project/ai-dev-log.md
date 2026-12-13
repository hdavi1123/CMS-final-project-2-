## Footer
- **prompt used** Asked Claude si to improve my Wordpress footer.php by improving its structure, accessibility, security, and responsive styling while keeping the same links and columns.
- **what ai generated:**  Claude reorganized my three php arrays into one main array called $footer_columns, allowing all three columns to display through one main foreach loop. It also added security functions such as esc_html(), esc_url(), and esc_attr(), along with accessibility improvements like aria labels and screen reader text.
- **what i changed and why:** I kept the original three columns and links but used the improved structure to make the code easier to manage, update, and maintain while improving security and accessibility.
- **what i wrote myself:**  I originally created the three php arrays ($attractions, $food_drink, and $travel), selected the Niagara Falls attractions, restaurants, wineries, and travel links, and wrote the html structure, headings, lists, foreach loops, comments, and copyright section. 


## Homepage
- **prompt used** Asked ai to help fix my homepage because the code was cut off and my cards were not loading.
- **what the ai generated for me** ai identified the cut-off tagline, missing closing tag, and incomplete comment words. It helped complete the code.
- **what i changed and why** I fixed the cut off code and moved the $highlights array into the correct place so the cards would display properly.
- **what i wrote myself** I created the homepage structure, hero banner, image, title, tagline, button, $highlights array, three highlight cards, and the foreach loops. 


## Style CSS (NO AI SECTION)
- **prompt used** No ai prompt was used. I wrote the CSS myself using what I learned in the program.
- **no ai generated for me**
- **what i chnaged and why** I chose a colour palette using Coolors that matched my website images. I also added breakpoints at 768px and 1024px to make the layout responsive.
- **what I wrote myself** I created the colour variables, fonts, page layouts, header, navigation, hero banner, cards, testimonials, inner pages, and footer styles. I also wrote media queries, hover effects, keyboard focus outlines, and reduced-motion support.

## Header 
- **prompt used** Here is my header.php file, help me make any improvements to make this better and more accessible
- **what ai generated for me** ai helped to improve the organization and accessibility of my header, including adding an aria label to the nav
- **what i chnaged and why** I kept the original code layout and made small improvements to make the header more accessible and organized. 
- **what i wrote myself** I wrote the html and php structure, including the site branding, website title, nav menu, Wordpress funtions and the header layout. 

# Inner pages
- **prompt I used** I used ai to help me improve the structure of my layout Wordpress page template.
- **what ai generated for me** Ai helped me to organize the page layout, including the page title, featured images and page content.
- **what i chnaged and why** I kept the original layout because it worked well for my website and made sure the content was displayed properly
- **what I wrote myself** I wrote the php loop, page banner, title, featured image section, content area and footer function


# Final project 1 dev log 

# **widget area**
prompt: Write the WordPress code to register a widget area called "Header" in functions.php and display it at the top of my header.php.

**response**:

You need to add the widget area in two places: functions.php and header.php.
1. Register the Header widget area in functions.php
Add this code to the bottom of your theme's functions.php file:
// Register Header Widget Area
function mytheme_widgets_init() {

    register_sidebar(array(
        'name'          => 'Header',
        'id'            => 'header-widget',
        'description'   => 'Widget area displayed at the top of the header.',
        'before_widget' => '<div class="header-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ));

}

add_action('widgets_init', 'mytheme_widgets_init');


2. Display the widget area in header.php
Add this code at the very top of your header.php, ideally immediately after the opening <header> tag:
<?php if (is_active_sidebar('header-widget')) : ?>
    <div class="header-widget-area">
        <?php dynamic_sidebar('header-widget'); ?>
    </div>
<?php endif; ?>


For example:
<header class="site-header">

    <?php if (is_active_sidebar('header-widget')) : ?>
        <div class="header-widget-area">
            <?php dynamic_sidebar('header-widget'); ?>
        </div>
    <?php endif; ?>

    <div class="site-branding">
        <!-- Your existing header content -->
    </div>

</header>


3. Add widgets through WordPress
1. Open your WordPress Dashboard.
2. Go to Appearance → Widgets.
3. Find the Header widget area.
4. Click the + button.
5. Add whichever widget you want (text, image, HTML, etc.).
Done!
 Your Header widget area is now registered and will display at the top of your website's header whenever it contains a widget.
Optional: CSS styling
You can style the widget area in your style.css:
.header-widget-area {
    width: 100%;
    padding: 15px 20px;
    text-align: center;
}

**questions**

1. Prompt - written above

2. What ai generated:
the ai helped me to create the code to help me create the code to register a header widget area in the funtions php page and display the header php. It generated the register_sidebar() funtion and used dynamic_sidebar() to show the widgets added through the wordpress dashboard. 

2. what you chnaged and why:
I used the widget area at the top of my header, above the site title and nav. I also included an is_active_sidebar() check so the area only displays when widgets have been added.

3. what you wote yourself:
I wrote and organized the header layout, invluding the site title, nav menu, social media icons and search form. I also added comments explaining how the widget area connects between the 2 php files. 

# **bootstrap integration**

1. Prompt:
Shared the assignment requirements and my existing functions.php with Claude, and asked for help loading Bootstrap into my theme

2. What ai generated: 
AI helped me add Bootstrap to my WordPress theme using wp_enqueue_style() to load the Bootstrap CSS and wp_enqueue_script() to load the Bootstrap JavaScript from the CDN.

3. what you changed and why:
I kept Bootstrap version 5.3.3 and made sure the JavaScript loaded in the footer so it wouldn't interfere with the page loading. I also kept my own theme stylesheet loading after Bootstrap so my custom styles could override it.

4. what you wrote yourself:
I wrote the rest of my theme setup in functions.php, including registering the navigation menu, enabling featured images, and loading my Google Fonts and Font Awesome.


# **Css card styling**

1. Prompt: 
did not use ai for this section

2. What ai generated: 
Nothing. I completed the CSS card styling myself without using ai.

3. What you changed and why:
I experimented with the spacing, colours, image sizes, borders, and layout to make the cards match the overall design of my website. I also added responsive breakpoints at 768px and 1024px so the cards would adjust to different screen sizes.

4. What you wrote yourself:
I wrote all the CSS for the cards, including the .card styling, images, headings, paragraphs, mauve top border, hover effects, and responsive grid layout. I also chose my own colour palette using Coolors to match the images on my website.

# **Footer nav**

1. Prompt: 
Shared my existing footer.php with Claude and asked for help replacing the 3 static footer columns with 3 WordPress menus.

2. What ai generated:
Updated code for register_nav_menus() in functions.php that registers three new locations (Footer Column 1, 2 and 3), and a new footer.php that loops through those locations and displays each one with wp_nav_menu(), using has_nav_menu() to skip any column without a menu. Each column heading comes from the menu's name in WP Admin.

3. what you chnaged and why:
I removed my old hard-coded link arrays, since the links now live in WordPress menus that the content manager can edit. My first functions.php update didn't save, so the footer locations were missing from the Customizer. I found this when only "Primary Menu" showed up, and I fixed it by re-saving the file

4. what you wrote yourself:
Created the three menus (Attractions, Food & Drink, Travel Resources) in Appearance → Menus, re-added all 11 links, assigned each menu to its footer location, and fixed a mix-up where the links first showed up in the header menu


**Final project 2 dev log entries**

# Theme contact info settings page 

- prompt used 
asked claude to help me with creating an in class settings page into a theme contact info page with four fields.

- what was ai generated
Claude helped me fix my mistakes with the API code with sanatize callbacks. It also helped me to find the issue of the box and chnage the colour to match the header to make it not vissable.

- what i chnaged and why
I moved the phone into a top bar and removed the box to match the colour of the header, I also set a real text colour because it was invisible and used a fake 555 number but using the Niagara 905.

- what I wrote myself I wrote the inedited settings api code and the header snipit that outputs the phone when the checkbox is saved as '1'. I also tested the checkbox and confired in the source page that the phone markup disappears when unchecked. 

# Footer widget and destination quick

- prompt used 
I asked claude to hep me check over my footer widjet area above the footer and help me fix why the email wasn;t showing up at first. 

- what was ai generated 
The ai generated an email and hours line using antispambot_()

- what i chnaged and why
I swapped in my own photo and rerote the alt text that it suggested

- what I wrote myself 
I added the register_sidebar() code, dynamic_sidebar() in the footer.php and the quick html and css


# shortcode and edge case testing

- prompt used  
i didnt need claude for this part

- what was ai generated 
N/A

- what i chnaged and why
I just restyled the button to match my site which wasn't needed but i wanted to

- what I wrote myself   
I made the shortcode page and added the shortcut blocks, one for each of the 3 tests. I also added one to my things to do page just as an example and when click on it goes to where you can book a boat tour just to show that the button works
 
 # contact form

- prompt used  
This is the section i chose to not use ai for 
        
- what was ai generated 
N/A

- what i chnaged and why
N/A

- what I wrote myself  
I fixed my search page because it stopped partway across the wide screen. I added "search-results" to the body tag so my lits max-width shrank the page. I remaned it search-results-list. I wrote the orginal search/php and styles and tested searchs without results. 

# 404 page 

- prompt used 
Didnt use claude for this

- what i wrote myself 
I didn;t have a 404 page so i made one that matches my page theme. I made a 404.php page with a 404 heading and a message. as well as my search form, a home button and my main menu pages a quick links, plus css using my themes colours. I tested it by using a missing url at desktop and mobile width