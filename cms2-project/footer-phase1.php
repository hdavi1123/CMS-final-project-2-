<?php

/* What this file does in the WordPress template hierarchy?
this file does nothing in the hierarchy, this file is not loaded by wordpress, get_foter() only loads the footer php so this file is kept for documentation purposes only

Why this file needs to exists as a seperate file?
this file needs to exist as a seperate file because it saved the phase 1 version of the footer before the ai refactor so the original can be compared to the final footer php file

How this file connects to other template files in this theme?
this file does not connect to any templates. the final phase 2 versions is in the footer php file which is loaded by get_footer() in the index php, page php and front-page php files.

*/


// Column 1: Attractions in Niagara Falls             
$attractions = array(                                 
    'Niagara Parks'        => 'https://www.           
niagaraparks.com',                                    
    'Niagara City Cruises' => 'https://www.           
niagaracruises.com',                                  
    'Clifton Hill'         => 'https://www.           
cliftonhill.com',                                     
    'Skylon Tower'         => 'https://www.skylon.    
com',                                                 
);                                                    
                                                      
                                                      
// Column 2: Wineries and food                        
$food_drink = array(                                  
    'Wineries of Niagara-on-the-Lake' => 'https://    
wineriesofniagaraonthelake.com',                      
    'Peller Estates'                  => 'https://www.
peller.com',                                          
    'Inniskillin'                     => 'https://www.
inniskillin.com',                                     
);                                                    
                                                      
                                                      
// Column 3: Travel resources                         
$travel = array(                                      
    'Niagara Falls Tourism' => 'https://www.          
niagarafallstourism.com',                             
    'GO Transit'            => 'https://www.gotransit.
com',                                                 
    'VIA Rail'              => 'https://www.viarail.  
ca',                                                  
    'Weather Canada'        => 'https://weather.gc.   
ca',                                                  
);                                                    
?>                                                    
                                                      
                                                      
<footer class="site-footer">                          
    <div class="footer-columns">                      
                                                      
                                                      
        <!-- Column 1: Links to popular attractions to see and do in Niagara Falls -->                    
        <div class="footer-column">                   
            <h3>Attractions</h3>                      
            <ul>                                      
                <?php foreach ($attractions as $name => $url) : ?>                                         
                    <li><a href="<?php echo $url; ? >"><?php echo $name; ?></a></li>                      
                <?php endforeach; ?>                  
            </ul>                                     
        </div>                                        
                                                      
                                                      
        <!-- Column 2: Links to local wineries and places to eat in the Niagara region -->               
        <div class="footer-column">                   
            <h3>Food &amp; Drink</h3>                 
            <ul>                                      
                <?php foreach ($food_drink as $name => $url) : ?>                                         
                    <li><a href="<?php echo $url; ? >"><?php echo $name; ?></a></li>                      
                <?php endforeach; ?>                  
            </ul>                                     
        </div>                                        
                                                      
                                                      
        <!-- Column 3: Links to help visitors plan their trip and get to Niagara Falls -->               
        <div class="footer-column">                   
            <h3>Travel Resources</h3>                 
            <ul>                                      
                <?php foreach ($travel as $name => $url) : ?>                                            
                    <li><a href="<?php echo $url; ? >"><?php echo $name; ?></a></li>                      
                <?php endforeach; ?>                  
            </ul>                                     
        </div>                                        
                                                      
                                                      
    </div>                                            
                                                      
                                                      
    <p class="footer-copyright">&copy; <?php echo date
('Y'); ?> <?php bloginfo('name'); ?></p>              
</footer>                                             
                                                      
                                                      
<?php wp_footer(); ?>                                 
</body>                                               
</html>                                               
                                                      
                                                      
                                                      