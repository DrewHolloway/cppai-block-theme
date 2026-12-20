=== CPP.AI (block theme) ===

Converted from "Gutenberg Grid Theme" (classic PHP) to a block theme.

== Install ==
1. FTP this whole folder to wp-content/themes/cppai-block-theme/
   (keep the old gutenberg-grid-theme folder until you're happy).
2. Appearance > Themes > CPP.AI > "Live Preview" to check it without switching.
3. Activate. The main menu is the block menu "Main Navigation" (created automatically
   on first load). Edit it in Appearance > Editor > Navigation and the header updates.
4. Delete error_log from the old theme folder on the server.

== What lives where ==
theme.json          Colours, fonts (self-hosted), font sizes, spacing, shadows, layout widths,
                    element styles (links, headings, buttons) and per-block defaults.
style.css           Theme header + only what theme.json can't do: page grid, header/footer
                    details, scroll reveal, code samples and plugin styling
                    (Contact Form 7, Swiper, Max Mega Menu, Yoast).
functions.php       Stylesheet + scripts, block styles, inc/ files (navigation, blocks),
                    [cppai_year] shortcode for the footer, SVG uploads (admins only).
templates/          index, home (blog), front-page, page, single, archive, search, 404,
                    plus page-title and page-narrow (pick under Page > Template).
parts/              header (Navigation block, menu "Main Navigation"), header-mega-menu (legacy), footer.
assets/fonts/       Inter, Poppins, JetBrains Mono (woff2, SIL OFL licences included).
assets/js/reveal.js Scroll fade-in using IntersectionObserver.

== Page grid ==
Page content uses a named-line CSS grid: full | wide | content | wide | full.
Normal blocks sit on "content" (1250px), Wide on 1400px, Full and top-level groups
and covers span the full width. Add class "narrow" to a group for 1000px content.

== Scroll reveal ==
Top-level groups and button rows in page content fade in. Add the class "reveal"
to any other block to opt it in. Nothing is hidden for visitors who prefer
reduced motion, or if JavaScript doesn't run.

== Spacing presets ==
10=0.25rem 20=0.5rem 30=1rem 40=1.5rem 50=2rem 60=up to 3rem 70=up to 4rem 80=up to 6rem
(old --space-xs .. --space-4xl).

== Block styles (Styles panel in the editor) ==
Button: Large. Columns: Cards, Testimonials. Paragraph: Eyebrow label (small blue
caps above a section heading). The existing "t-four-items" columns and quote/name
testimonial columns get the Cards / Testimonials look automatically.

== Tabs and Accordion blocks (replace Getwid) ==
blocks/             Our own Tabs and Accordion blocks (inserter: "Tabs", "Accordion").
                    Front end is rendered in PHP (render.php), so changing the design
                    never breaks saved pages. Editor script: assets/js/blocks-editor.js
                    (plain JS, no build step).
inc/getwid-migration.php  Tools > Replace Getwid blocks: previews and converts every
                    page still using Getwid Tabs/Accordion. After it says none are left,
                    deactivate and delete Getwid, then this file and its require line
                    in functions.php can go.
