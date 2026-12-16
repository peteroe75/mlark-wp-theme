# Open source, Ai Assisted, WP Skeleton Theme - by Meadowlark IT -  Peter Roe

### Current Version 2.1.2
Tested with PHP 8.4/ WP 7.2 

### sha256 for live theme 2.1.2: 2356612e51c0ca61cb772fc615771d1610e59e7cc2fae51865e4147874d80464 
(For live zip only, not this repo)


## MEADOWLARK IT SKELETON WP THEME

It is a system to allow you to write HTML/CSS/JS into WordPress posts and pages as well as HEADER/ FOOTER parts. It defines a custom post type (CPT), out of the box containing a header/footer post that contains the HTML for the header/footer.

It also contains a demo component and system for adding it to other posts/pages as either a rooted shortcode or editable object.

Page/post content is saved on a per-item basis to the database. You simply write HTML/CSS/JS into the native WordPress post/page editor and on the front-end it is rendered as written.

Using the native WP Custom HTML block you can create very rich layouts and entire websites. With the help of LLM assisted HTML/CSS/JSS creation. Or you can use blocks, woohoo blocks.

It keeps the entire front-end HTML codebase compartmentalized in the database (like page builders). Because this is WordPress, you get the vast existing ecosystem, but now the frontend can return to native primitive web languages.

Part of this approach can be seen as "risky", for if a rogue user is able to store code in your DB, then when you visit your site you will be running that code as a privileged user, potentially. There are some safetys in WP and this plugin that stop the worst "open door usecases" of this, it is an inherent feature/ flaw, depending on who you ask, this theme will return whatever is in the DB. So be careful what ends up in there! The same for every site!

## CREATE CHILD THEME BEFORE UPDATE, if you need too...



# INSTALL COMMAND FOR WP-CLI: 

```bash
cd to/your/wp/themes/
wget https://assets.meadowlarkit.dev/skele-theme/meadowlark-skele-2.1.2-theme.zip && \
echo "2356612e51c0ca61cb772fc615771d1610e59e7cc2fae51865e4147874d80464  meadowlark-skele-2.1.2-theme.zip" | sha256sum -c - && \
wp theme install meadowlark-skele-2.1.2-theme.zip
```
## Safe updates:

```bash
cd to/your/wp/themes/
wget https://assets.meadowlarkit.dev/skele-theme/meadowlark-skele-X.X.X-theme.zip && \
echo "SHA_FROM_ABOVE  meadowlark-skele-X.X.X-theme.zip" | sha256sum -c - && \
wp theme install meadowlark-skele-X.X.X-theme.zip --force
```

---
### How To Use:

### The recommended structure of CSS

- **styles.css**  
  Unchanged from GitHub, only defines primitives

- **admin.css**  
  Untouched from GitHub, does backend stuff

- **site.css**  
  THIS IS SITE SPECIFIC, this defines “this site’s” global CSS

- **headfoot.css**  
  This defines header and footer CSS, basically the last styles before the actual page. Optionally use CSS area of WP code block.

- **Page CSS**  
  This is where you write complex page section css for the html, NEW WITH WP 7.0 NATIVE CSS Area of code block can be used


That is it. You are free to make as much as you want global, but modern web has so many one-off sections we end up rewriting it all anyway per section.

A strategy can be just inlining on a per-page basis. Posts are not the same—you will have some sort of global `post.css` / `product.css`.

.mlark-wrap and .mlark-const are setup out of the box to provide basic viewwidth boilerplate. 

---

### How to build PHP functions to mimic common plugins

This is a static theme. Because of this, you do not need to worry about updating it past simple PHP calls that will become outdated as time goes on.

Because of this, I advise using the theme as a base to create additional mild PHP functionality natively in your site instead of using a code snippets manager as we do.

Yes, this creates an “unmaintainable professional PHP environment.” However, in 2026 we have LLMs, so that simply is not as big of a problem as it has been.

---

### HTML / JS

NEW FOR WP 7.0

New "CustomHTML" block has tabbed interface for adding HTML/JS/CSS on a per block basis nativly. As of 5/27/2026 I am not touching it as I fear it could break backwards compatability. 

7/21/2026:

Updating theme to fully support new block type. It really makes this theme work much cleaner and more safely! 

---

### External plugins

Should work better than with conventional builders.

---

### GOTCHAS

You must be very familiar with traditional HTML/JS/CSS/PHP/WordPress for this to yield a real site.

With that said, you can use LLMs to sort through mistakes and learn very quickly.

The idea of this theme is that once a site is set up, even a novice web person can get in and start making heavy changes without breaking anything—or at least quickly being able to fix it.

**PHP IS NOT A FRONTEND LANGUAGE. REMEMBER, KITTIES. Make a child theme, expect to create "templates"**

Other than that, copy and paste away—that’s the point. When the LLMs start choking, break it into smaller pieces like you should have done in the first place.

The end product, if done well, is more stable and a better value for the client than any plugin/theme/page-builder vendor lock-in hotness.

Return to primitives. It’s time.

---
# If this Meme loads it means the server is online...
![Hero screenshot](https://assets.meadowlarkit.dev/skele-theme/always-has-been.jpg))


 This program is free software; you can redistribute it and/or modify
    it under the terms of the GNU General Public License as published by
    the Free Software Foundation; either version 2 of the License, or
    (at your option) any later version.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License along
    with this program; if not, write to the Free Software Foundation, Inc.,
    51 Franklin Street, Fifth Floor, Boston, MA 02110-1301 USA.

**Peter Roe**


---------------------------------------------

Release Notes:

2.1.2 (12-16-2026) 
This is the first time you can update and install the theme using native WP facilities. It includes and update handler and style.css with web address of updates.
Small changes made to increase security and comply with WP best practices. This project might never make it to WP repos, maybe that is for the best...
THIS IS THE FIRST RELEASE NOTE


Updates - 
I am publishing notes here 

Update 12/14/2026 I need to check out Ipsum. I still use this skeleton theme but Ipsum seems to allow the header and footer applicability I was after? IDK. We shall see. MORE TESTING NEEDED.
I will keep this updated for all 0 of you who care. I am happy to see WP take a direction that I saw as well. We are both alone but somehow coordinated efforts find a way? Maybe?

Update 12/16/2026 I have reviewed Ipsum. If you would like a lesson in "what in actual WP theme" looks like. Look at Ipsum. If you need a bare metal theme this repo is stil a good way.
Simply, this theme is for someone who likes the "old ways" of WP. I think. CPT and child themes. It is what I learned to build with years ago. I feel at this time I will continue to use my theme 
for sites. But Ipsum is a good thing I will likely use it for my website because it is such a demonstration of what WP core has turned into. I am continuing to build this repo.


