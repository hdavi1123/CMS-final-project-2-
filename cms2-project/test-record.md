# Search Feature – Test Record
Name: Holly Davis
Theme: cms2-project (Explore Niagara Falls)
Local site: http://cms2-project.local
Date: 

Expected results were written before running each test.

## Test 1 – Known word
Input: search "boat" (appears in my Boat Tours content)
Expected: URL changes to /?s=boat. Results page loads with my header and footer.
Heading says Search results for "boat" with a result count. Each result shows
a linked title, type label and excerpt.
Actual:
Pass?:
Correction made:

## Test 2 – Unmatched term
Input: search "zzqxv123"
Expected: URL changes to /?s=zzqxv123. Same header and footer. "No matches found"
box with tips, a second search form and a link home. NOT the 404 page.
Actual:
Pass?:
Correction made:

## Test 3 – Result link
Input: from Test 1, click the first result title
Expected: opens the correct page/post, and the URL matches that page's permalink.
Actual:
Pass?:
Correction made:

## Test 4 – Search again from the no-results page
Input: on the Test 2 page, search "boat" in the second form
Expected: results page for "boat" appears.
Actual:
Pass?:
Correction made:

## Test 5 – Keyboard only
Input: Tab to the search box, type "falls", Tab to the button, press Return.
Then Tab to a result and press Return.
Expected: visible focus outline on the search box, button and links. Return
submits the search and opens the result. Focus never gets stuck.
Actual:
Pass?:
Correction made:

## Test 6 – Narrow viewport
Input: dev tools, phone view at 375px wide. Check header, results and no-results page.
Expected: search button stacks under the box, no sideways scrolling, text readable.
Actual:
Pass?:
Correction made:

## Corrections / problems found during the activity
- searchform.php line 1 error (“Undefined constant php”), fixed by correcting the opening <?php tag
- Changed textdomain to cms2-project
- First search CSS used the wrong colours, so I changed it to use my theme’s variables (--night, --mist, --lavender, --mauve)

## How the s field connects the form to WordPress
(in my own words)

## AI use
Tool: Claude
Prompts: 
What I changed / checked myself: