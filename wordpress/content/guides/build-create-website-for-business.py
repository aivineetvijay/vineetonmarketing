"""Builds content/guides/create-website-for-business.json from the approved Claude doc
"How to Create a Website for Your Business" (8 Dec 2026), with an intro and FAQ added for the keywords
"how to create a website" and "create a website for your business". Usage: python3 build-create-website-for-business.py <out.json>
Block types are rendered by wordpress/build/pages/guides.php."""
import json, sys

def a(text, href):
    return '<a href="%s">%s</a>' % (href, text)

def b_(s):
    return '<strong>%s</strong>' % s

def c_(s):
    return '<code>%s</code>' % s

HOST = 'https://docs.hostinger.com/wordpress/installing'
GSC_H = 'https://www.hostinger.com/support/3692620-how-to-add-a-domain-to-google-search-console/'
WP_SE = 'https://wordpress.org/documentation/article/site-editor/'
WP_NAV = 'https://wordpress.org/documentation/article/site-editor-navigation'
SITEKIT = 'https://support.google.com/analytics/answer/11898619'
KEYEV = 'https://support.google.com/analytics/answer/13128484'
PSI = 'https://pagespeed.web.dev/'
DH = 'https://www.dreamhost.com/blog/wordpress-7-0/'
CB = 'https://costbench.com/software/cms/wordpress-com/free-plan'
GSC = 'https://search.google.com/search-console'

b = [
 ['intro', "Here's how to create a website for your business on WordPress, step by step, from buying the domain to showing up on Google. It's written for beginners and uses Hostinger for hosting. Other hosts work the same way, with different menu names."],

 ['part', '', 'At a glance', 'at-a-glance'],
 ['p', "You finish with a live business website on your own domain, with Home, About, Services and Contact pages, a contact form, the padlock (HTTPS) and Google tools that show you who visits."],
 ['figure', 'business-website-parts'],
 ['p', "You build it left to right: first the domain, then WordPress, then your pages. Google tools come last."],

 ['part', '', 'Before you start', 'before-you-start'],
 ['kit', [
   ['You need', "An email address, a Google account and a payment card."],
   ['Have ready', "Your business name and logo, a short description of each service, your contact details and a few photos you own."],
   ['Time', "An afternoon to get the site live, then a day or two to write your pages."],
 ]],
 ['sub', "Words you'll see"],
 ['glossary', ['Word', 'What it means'], [
   [b_('Domain'), "Your web address, such as yourbusiness.com. You pay for it every year."],
   [b_('Hosting'), "The computer that stores your website and shows it to visitors."],
   [b_('WordPress'), "The free software you build the site with. Your host installs it for you."],
   [b_('Theme'), "Your site's design: layout, fonts and colours."],
   [b_('Plugin'), "An add-on that gives WordPress a new feature, such as a contact form."],
   [b_('SSL / HTTPS'), "What puts the padlock next to your address. Most hosts include it free."],
   [b_('Sitemap'), "A list of your pages that helps Google find them."],
 ]],

 ['part', '1', 'Plan your pages', 'part-1'],
 ['step', '1.1', 'List your pages', [
   ['p', "Most small businesses need five pages:"],
   ['list', [
     b_('Home:') + " what you do and who you do it for",
     b_('About:') + " who you are and why people can trust you",
     b_('Services:') + " what you offer (one page per service if you have three or more)",
     b_('Contact:') + " your form, phone, email and address",
     b_('Privacy Policy:') + " needed once you collect form details",
   ]]]],
 ['step', '1.2', 'Pick your main button', [
   ['p', "Decide the one thing you want visitors to do, such as call, book or ask for a quote. That button goes on every page."],
   ['check', "You have your page list and the words for your main button, for example “Book a free consultation”."]]],

 ['part', '2', 'Get your domain and hosting', 'part-2'],
 ['rec', 'Just want to practise for free?', "WordPress.com has a free plan, but your address ends in wordpress.com, it shows ads and you can't add plugins (" + a('CostBench', CB) + "). Use it to practise, not for your business."],
 ['step', '2.1', 'Buy a WordPress hosting plan', [
   ['p', "Go to your host's website and choose a WordPress plan. Make sure it includes a free SSL certificate and backups."]]],
 ['step', '2.2', 'Add your domain at checkout', [
   ['p', "Search for your business name and add the domain to your order. Choose " + b_('.com') + ", or your country's ending (such as " + b_('.ae') + ") if you only serve one country. Skip hyphens and numbers, because people mishear them."],
   ['rec', 'Tip', "Buy the domain in your own name and email, not your web designer's. Whoever holds the account controls the domain."]]],
 ['step', '2.3', 'Turn on auto-renew', [
   ['p', "In your domain settings, switch on " + b_('Auto-renew') + ". If the domain lapses, your website and email go offline."],
   ['check', "Your domain shows as " + b_('Active') + " in your hosting account."]]],

 ['part', '3', 'Create your website on WordPress', 'part-3'],
 ['step', '3.1', 'Install WordPress', [
   ['p', "In hPanel, go to " + b_('Websites → Add website') + " and choose " + b_('WordPress') + ". Pick your domain, enter your email and a password (or click " + b_('Generate password') + "), then click " + b_('Edit') + " and change the username to anything except " + c_('admin') + " (" + a('Hostinger docs', HOST) + ")."],
   ['figure', 'hostinger-wordpress-setup-steps'],
   ['p', "Pick your domain (1), enter your email (2), set a password (3), then change the username (4)."],
   ['check', "yourbusiness.com/wp-admin shows the WordPress login page."]]],
 ['step', '3.2', 'Delete the sample content', [
   ['p', "Log in at yourbusiness.com/wp-admin. Go to " + b_('Posts → All Posts') + " and delete " + b_('Hello world!') + " Then go to " + b_('Pages') + " and delete " + b_('Sample Page') + "."]]],
 ['step', '3.3', 'Choose a design', [
   ['p', "Go to " + b_('Appearance → Themes') + ", click " + b_('Add New Theme') + " and pick a free theme. " + b_('Twenty Twenty-Five') + ", made by the WordPress team, is a safe start. Then open " + b_('Appearance → Editor → Styles') + " to set your colours and fonts (" + a('WordPress docs', WP_SE) + ")."]]],
 ['step', '3.4', 'Create your pages', [
   ['p', "Go to " + b_('Pages → Add New Page') + " and create each page from your list. Give every page a clear heading, such as “Dental Implants in Dubai” rather than “Welcome”, and put your main button at the bottom."],
   ['check', "All your pages show as " + b_('Published') + " under " + b_('Pages') + "."]]],
 ['step', '3.5', 'Set your homepage', [
   ['p', "Go to " + b_('Settings → Reading') + ", choose " + b_('A static page') + ", set " + b_('Homepage') + " to Home and click " + b_('Save Changes') + "."],
   ['figure', 'wordpress-reading-settings-steps'],
   ['p', "Open " + b_('Reading') + " (1), set your homepage (2), leave the search engine box unticked (3), then save (4)."]]],
 ['step', '3.6', 'Make your web addresses readable', [
   ['p', "Go to " + b_('Settings → Permalinks') + ", choose " + b_('Post name') + " and click " + b_('Save Changes') + ". Your pages then read yourbusiness.com/services/ instead of yourbusiness.com/?p=123."]]],
 ['step', '3.7', 'Add a menu', [
   ['p', "Go to " + b_('Appearance → Editor → Navigation') + " and add Home, About, Services and Contact (" + a('WordPress docs', WP_NAV) + ")."]]],
 ['step', '3.8', 'Add a contact form', [
   ['p', "Go to " + b_('Plugins → Add New Plugin') + ", search for " + b_('WPForms') + ", click " + b_('Install Now') + ", then " + b_('Activate') + ". Make a short form (name, email, phone, message) and add it to your Contact page."]]],
 ['step', '3.9', 'Add an SEO plugin', [
   ['p', "Install and activate " + b_('Yoast SEO') + " the same way, then follow its setup wizard. It creates the sitemap Google needs at " + c_('yourbusiness.com/sitemap_index.xml') + "."]]],
 ['step', '3.10', 'Get help from AI (optional)', [
   ['p', "WordPress 7.0 and later can connect to AI from Anthropic, Google or OpenAI under " + b_('Settings → Connectors') + ". Nothing is switched on until you add one (" + a('DreamHost', DH) + "). Use AI for first drafts, then check every fact and rewrite it in your own words."],
   ['check', "Your pages are live, the menu works, and the form is on your Contact page."]]],

 ['part', '4', 'Check everything before launch', 'part-4'],
 ['step', '4.1', 'Look for the padlock', [
   ['p', "Open your site and check for the padlock next to the address. No padlock? Turn on the free SSL certificate in your hosting account, then make sure both addresses under " + b_('Settings → General') + " start with " + c_('https://') + "."]]],
 ['step', '4.2', 'Let Google find you', [
   ['p', "Go to " + b_('Settings → Reading') + " and make sure " + b_('Discourage search engines from indexing this site') + " is unticked. If it's ticked, Google won't show your site."]]],
 ['step', '4.3', 'Publish a privacy policy', [
   ['p', "Go to " + b_('Settings → Privacy') + ", edit the draft policy WordPress made for you, and publish it. Add a link to it in your footer."]]],
 ['step', '4.4', 'Test on your phone', [
   ['p', "Open every page on your phone. Tap every button and menu link."]]],
 ['step', '4.5', 'Send yourself a test enquiry', [
   ['p', "Fill in your own contact form. If the email doesn't arrive (check spam too), install the " + b_('WP Mail SMTP') + " plugin and connect it to your business email."],
   ['check', "The padlock shows, your test enquiry arrived, and every page works on your phone."]]],

 ['part', '5', 'Get found on Google', 'part-5'],
 ['step', '5.1', 'Add your site to Search Console', [
   ['p', "Go to " + a('Search Console', GSC) + ", click " + b_('Add property') + " and choose " + b_('Domain') + ". Type your domain and click " + b_('Continue') + "."],
   ['figure', 'search-console-domain-property-steps'],
   ['p', "Type your domain in the " + b_('Domain') + " box (1) and click " + b_('Continue') + " (2). Ignore the " + b_('URL prefix') + " side."]]],
 ['step', '5.2', 'Prove you own the domain', [
   ['p', "Google shows you a TXT record. Copy it. In hPanel, open your domain's DNS settings and add a record with type " + c_('TXT') + ", name " + c_('@') + " and the value you copied. Go back to Search Console and click " + b_('Verify') + " (" + a('Hostinger guide', GSC_H) + ")."],
   ['check', "Search Console says " + b_('Ownership verified') + ". If it fails, wait 30 minutes and click " + b_('Verify') + " again."]]],
 ['step', '5.3', 'Submit your sitemap', [
   ['p', "In Search Console, open " + b_('Sitemaps') + ", type " + c_('sitemap_index.xml') + " and click " + b_('Submit') + "."]]],
 ['step', '5.4', 'Add Google Analytics', [
   ['p', "Go to " + b_('Plugins → Add New Plugin') + ", then install and activate " + b_('Site Kit by Google') + ". Click " + b_('Site Kit') + " in the left menu, tick " + b_('Connect Google Analytics as part of your setup') + ", click " + b_('Sign in with Google') + " and follow the prompts (" + a('Google', SITEKIT) + ")."],
   ['check', "Visit your site on your phone, then open " + b_('Reports → Realtime') + " in Google Analytics. Your visit shows up within a minute or two."]]],
 ['step', '5.5', 'Link your Google Business Profile', [
   ['p', "Open your Business Profile, click " + b_('Edit profile') + " and add your new web address in the " + b_('Website') + " field."],
   ['check', "Search Console is verified, your sitemap is submitted, Google Analytics shows visits, and your Business Profile links to your site."]]],

 ['part', '', 'Common mistakes', 'common-mistakes', 'Avoid these'],
 ['trouble', ['Mistake', 'What happens', 'Fix'], [
   ["Domain bought in your web designer's account", "You can't change host or designer without their help", "Move the domain into an account in your own name"],
   [b_('Discourage search engines') + " left ticked", "Your site never shows up on Google", "Untick it under " + b_('Settings → Reading')],
   ["Web addresses left as " + c_('?p=123'), "Links are hard to share and tell Google nothing", "Switch to " + b_('Post name') + " under " + b_('Settings → Permalinks') + " before you publish"],
   ["Contact form never tested", "Enquiries go missing and you don't know", "Send yourself a test from the live site (Step 4.5)"],
 ]],

 ['part', '', 'If something goes wrong', 'troubleshooting'],
 ['trouble', ['What you see', 'Why', 'Fix'], [
   ["Your domain shows a “parked” or “coming soon” page", "The domain change hasn't spread yet", "Wait up to 48 hours"],
   ["The browser says " + b_('Not secure'), "The SSL certificate isn't switched on", "Turn on SSL in your hosting account (Step 4.1)"],
   ["A blank page or “There has been a critical error” after adding a plugin", "The plugin clashes with your theme or another plugin", "Open the recovery link WordPress emails you and turn that plugin off"],
   ["Search Console won't verify", "The TXT record hasn't spread yet", "Wait 30 minutes, then click " + b_('Verify') + " again"],
   ["Google Analytics shows no visits", "Site Kit isn't connected, or an ad blocker hides you", "Check " + b_('Site Kit → Settings') + ", then test on your phone"],
 ]],

 ['part', '', "Check it's working", 'check-its-working'],
 ['p', "Do this on your phone, using mobile data rather than your office Wi-Fi."],
 ['checklist', [
   "Type your domain into the browser. The site loads with a padlock.",
   "Tap every menu item. Every page loads, with no sample text left.",
   "Send a test enquiry. It arrives in your inbox.",
   "Check Google Analytics " + b_('Realtime') + ". Your visit shows up.",
   "Within a week, Search Console's " + b_('Pages') + " report starts listing your pages.",
 ]],
 ['sub', 'Quick-reference checklist'],
 ['checklist', [
   "Page list and main button decided",
   "Hosting bought, domain active, auto-renew on",
   "WordPress installed, username isn't " + c_('admin'),
   "Sample content deleted, theme chosen",
   "Pages published, homepage set",
   "Post name permalinks, menu added",
   "WPForms and Yoast SEO installed",
   "Padlock showing, search engines allowed",
   "Privacy policy published and linked",
   "Phone test done, test enquiry received",
   "Search Console verified, sitemap submitted",
   "Site Kit connected to Google Analytics",
   "Website added to your Google Business Profile",
 ]],

 ['part', '', 'Level up', 'level-up'],
 ['next', [
   ['Add one page per service', "Each one can rank on Google for that service."],
   ['Track enquiries in Google Analytics', "Mark form submissions as a key event (" + a('Google', KEYEV) + ") before you spend on ads."],
   ['Check your speed', "Run your homepage through " + a('PageSpeed Insights', PSI) + " and fix anything marked red."],
   ['Ask for reviews', "Ask every happy customer for a Google review."],
 ]],

 ['part', '', 'How to create a website: common questions', 'faq'],
 ['faq', [
   ['How do I create a website?', "To create a website, plan your pages, buy a WordPress hosting plan with your domain, install WordPress, build Home, About, Services and Contact pages, check the padlock and contact form, then connect Google Search Console and Google Analytics. Each phase of this guide ends with a checkpoint so you know it worked."],
   ['What is the easiest way to create a website?', "For most beginners it's WordPress on a hosting plan that installs WordPress for you, as in this guide. You build pages by clicking and typing, and you own the site. All-in-one website builders are simpler to start but harder to move to another host later."],
   ['How long does it take to create a website?', "About an afternoon to get the site live if you follow the steps in order, then a day or two to write and polish your pages."],
   ['Do I need to know how to code to create a website?', "No. Your host installs WordPress for you, and you build pages, menus and forms from the WordPress dashboard by clicking and typing."],
   ['How much does it cost to create a website?', "You pay for a domain every year and for a WordPress hosting plan. WordPress itself is free, and the plugins in this guide (WPForms, Yoast SEO, Site Kit by Google and WP Mail SMTP) have free versions. Choose a hosting plan that includes a free SSL certificate and backups."],
   ['Can I create a website for free?', "You can practise on WordPress.com's free plan, but your address ends in wordpress.com, it shows ads and you can't add plugins (" + a('CostBench', CB) + "). For a business, use your own domain and hosting."],
   ['How do I get my website on Google?', "Make sure " + b_('Discourage search engines from indexing this site') + " is unticked, verify your domain in Google Search Console, submit your sitemap and add your website to your Google Business Profile. Search Console's " + b_('Pages') + " report usually starts listing your pages within a week."],
 ]],

 ['part', '', 'Sources', 'sources', 'References'],
 ['p', "Menu paths were checked against these pages on 8 December 2026. If a label on your screen looks different, the official page has the latest version."],
 ['list', [
   a('Hostinger: Installing WordPress', HOST),
   a('Hostinger: How to add a domain to Google Search Console', GSC_H),
   a('WordPress.org: Site Editor', WP_SE),
   a('WordPress.org: Site Editor navigation', WP_NAV),
   a('Google Analytics Help: Site Kit plugin (WordPress)', SITEKIT),
   a('Google Analytics Help: Mark events as key events', KEYEV),
   a('Google: PageSpeed Insights', PSI),
   a('DreamHost: WordPress 7.0 “Armstrong” (Connectors screen)', DH),
   a('CostBench: WordPress.com free plan', CB),
 ]],
]

json.dump(b, open(sys.argv[1], 'w', encoding='utf-8'), ensure_ascii=False, indent=0)
