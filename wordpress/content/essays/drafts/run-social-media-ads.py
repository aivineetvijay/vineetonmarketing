"""Builds content/essays/run-social-media-ads.json from the Checkpoint 2 review doc (20 Nov 2026).
Usage: python3 run-social-media-ads.py <out.json>"""
import json, sys

def a(text, href):
    return '<a href="%s">%s</a>' % (href, text)

SITE = 'https://vineetonmarketing.com'
META_CAPI = 'https://www.facebook.com/business/help/2041148702652965'
TT_EVENTS = 'https://ads.tiktok.com/help/article/events-api'
META_LEARN = 'https://www.facebook.com/business/help/112167992830700'
TT_LEARN = 'https://ads.tiktok.com/help/article/learning-phase'
TT_FUND = 'https://www.tiktok.com/business/blog/tiktok-fundamentals-unlock-full-potential-tiktok-advertising'
META_ADV_LEADS = 'https://www.facebook.com/business/ads/meta-advantage-plus/leads'
STAPE = 'https://stape.io/news/meta-on-device-conversion-measurement'
META_CREATIVE = 'https://www.facebook.com/business/help/297506218282224'

toc = [
    ['What are paid social ads, in plain language?', 'what-is-paid-social'],
    ['Paid social creates demand. Search catches it.', 'social-vs-search'],
    ["Why the hospital's cheap leads cost it more", 'cheap-leads'],
    ["Meta or TikTok: what's different?", 'meta-vs-tiktok'],
    ['The Seven-Decision Launch Sheet', 'launch-sheet'],
    ['How to run social media ads: your first campaign, step by step', 'setup-steps'],
    ['How much should you spend, and how long should you wait?', 'budget-and-time'],
    ['How do you tell if paid social is actually working?', 'is-it-working'],
    ['Where paid social breaks', 'where-it-breaks'],
    ['Frequently asked questions', 'faq'],
]

b = [
 ['p', "<strong>A multi-specialty hospital I worked with in the UAE was getting plenty of leads from its Meta ads. Cheap ones, too. The problem? Very few turned into booked appointments. So here's how to run social media ads that actually work: decide the business result first, track that result properly, pick one objective, keep the structure simple, give the platform three to five creatives, then leave it alone for a week. Judge it on bookings or sales, not on what the ad platform reports.</strong>"],
 ['p', "That's the short answer. Here's the story behind it, and the seven decisions I now make before any Meta or TikTok campaign goes live."],
 ['box', 'Key takeaways', 'ul', [
   "Paid social ads create demand by reaching people who aren't searching yet, so the offer and the creative do more of the work than tight targeting does.",
   "On Meta, Advantage+ audience is switched on by default for Leads, Sales and App campaigns, so your real levers are the objective, the conversion signal and the creative.",
   "Track the result you care about with the Meta Pixel and Conversions API, or the TikTok Pixel and Events API, and optimise for that event, not an early click.",
   "Meta says an ad set usually needs about 50 optimisation events in a week to leave the learning phase, so budget for that and avoid big edits for the first seven days.",
   "Judge campaigns in your CRM. Reported conversions can rise without real customers rising, especially since Meta started measuring some conversions on customers' devices in November 2026."]],
 ['toc', 'In this article', toc],

 ['h2', toc[0][0], toc[0][1]],
 ['p', "Paid social ads are posts you pay a platform such as Facebook, Instagram or TikTok to show to people who don't follow you. They appear in the feed, Stories or Reels, marked \"Sponsored\"."],
 ['p', "You can run them in two ways. You can press \"Boost\" on a post you've already published, or you can build a campaign in Meta Ads Manager or TikTok Ads Manager."],
 ['p', "Boosting is quick, but it gives you very few choices. Ads Manager lets you choose the objective, the conversion you want, the lead form, the budget and the creative."],
 ['p', "<strong>If the goal is leads or sales, use Ads Manager. Boost is for reach, not results.</strong>"],

 ['h2', toc[1][0], toc[1][1]],
 ['p', "Most of my work sits in search and Performance Max. So I came to paid social with a search marketer's habits, and some of them were wrong."],
 ['p', "On Google, the person is already looking. They've typed \"cardiologist near me\". On Meta or TikTok, they're scrolling past a friend's holiday photos. Your ad interrupts them."],
 ['p', "That changes what does the work."],
 ['table', ['Search ads', 'Paid social ads'], [
   ['The person is looking for you', 'The person is scrolling past you'],
   ['You catch demand that already exists', "You create demand that didn't exist a second ago"],
   ['Keywords and intent do most of the work', 'The creative and the offer do most of the work'],
   ['A click is a fairly strong signal', 'A click is a weak signal, so optimise for the real result']]],
 ['p', "<strong>In search, the keyword finds the person. In social, the creative does.</strong>"],

 ['h2', toc[2][0], toc[2][1]],
 ['p', "Back to the hospital. Last year, its Meta campaigns looked healthy in Ads Manager. Leads were coming in, and they were cheap. The call centre told a different story. Many people didn't pick up. Some didn't remember filling in a form."],
 ['p', "So I went through the account. Three things stood out."],
 ['ol', [
   "<strong>The forms let anyone through.</strong> They were instant forms on Meta's default \"More volume\" type, with no questions beyond name and number. One tap and the lead was sent.",
   "<strong>The budget was sliced too thin.</strong> It was spread across many ad sets, each with its own <a href=\"https://vineetonmarketing.com/target-audience/\">narrow interest audience</a>. None of them got enough results to learn.",
   "<strong>The campaign was learning from the wrong thing.</strong> It ran on an Engagement objective, so Meta optimised for taps and interactions, not submitted leads. So Meta found people who tap, not people who book."]],
 ['p', "Here's what I changed. I switched the forms to the \"Higher intent\" type, which adds a review screen before the lead is sent, and added two qualifying questions: which speciality they needed, and when they'd like to come in. I merged the ad sets into a few broad ones. I moved it to the Leads objective and optimised for the submitted lead. And I added more creative variations, in Arabic and English."],
 ['p', "The result? Cost per lead came down, and far more of those leads became booked appointments."],
 ['quote', "Cheap leads are only cheap until someone has to call them.", ''],

 ['h2', toc[3][0], toc[3][1]],
 ['p', "Both platforms work the same way underneath. There's an auction, a learning phase, and a system that finds the audience for you. The details differ."],
 ['p', "I've run Meta campaigns on client accounts. I haven't run TikTok campaigns myself, so the TikTok column below comes straight from TikTok's own help pages."],
 ['table', ['What you set up', 'Meta (Facebook, Instagram)', 'TikTok', 'Source'], [
   ['<strong>Where you build it</strong>', 'Meta Ads Manager', 'TikTok Ads Manager', 'Platform help centres'],
   ['<strong>Tracking</strong>', 'Meta Pixel plus Conversions API', 'TikTok Pixel plus Events API, with event deduplication', a('Meta', META_CAPI) + ', ' + a('TikTok', TT_EVENTS)],
   ['<strong>Leaving the learning phase</strong>', 'About 50 optimisation events in the week after the last significant edit', 'Volatility usually falls after about 25 results or 7 days; about 50 conversions is the strongest sign', a('Meta', META_LEARN) + ', ' + a('TikTok', TT_LEARN)],
   ['<strong>Budget rule of thumb</strong>', 'Enough to buy about 50 optimisation events a week per ad set', 'About 50 times your target cost per action', "Author's maths from Meta's rule; " + a('TikTok for Business', TT_FUND)],
   ['<strong>Creative</strong>', 'Several variations, built vertical for Reels and Stories', '3 to 5 creatives per ad group', "Author's practice; " + a('TikTok for Business', TT_FUND)]]],
 ['cite', "Source: Meta Business Help Centre, TikTok Business Help Centre and TikTok for Business, checked November 2026."],
 ['p', "If you're in the UAE and wondering about Snapchat too, I've written a separate guide on " + a('how to tell whether Snapchat advertising suits your brand', SITE + '/snapchat-advertising-uae/') + "."],

 ['h2', toc[4][0], toc[4][1]],
 ['p', "This is what I fill in before any campaign goes live. Each line is a decision, not a setting. If you can't answer one, you're not ready to launch."],
 ['callout', 'Framework', 'The Seven-Decision Launch Sheet', 'ol', [
   "<strong>Goal.</strong> The business result you'll judge it on, such as a booked appointment or a sale. Not a platform metric.",
   "<strong>Platform.</strong> Where your customers actually scroll. Start with one.",
   "<strong>Signal.</strong> The event you'll optimise for, tracked in the browser and from your server.",
   "<strong>Objective.</strong> One campaign objective that matches the signal, such as Leads or Sales.",
   "<strong>Structure.</strong> As few ad sets as you can, with broad audiences.",
   "<strong>Creative.</strong> Three to five variations, made for the feed, in every language your customers use.",
   "<strong>Patience.</strong> A budget that can buy about 50 results a week, and seven days without big edits."]],
 ['p', "Notice what isn't on the list: interests. On Meta today, " + a("they're mostly a suggestion", META_ADV_LEADS) + "."],

 ['h2', toc[5][0], toc[5][1]],
 ['p', "Here's the order I follow on Meta. TikTok Ads Manager follows a similar path."],
 ['ol', [
   "<strong>Set up your accounts.</strong> Create a business portfolio in Meta Business Suite and an ad account inside it. On TikTok, create a TikTok for Business account and an ad account.",
   "<strong>Install tracking.</strong> Add the Meta Pixel to your site and connect the Conversions API, which sends events from your server as well as the browser. On TikTok, use the Pixel and the Events API together, with event deduplication switched on. Test the events before you spend anything.",
   "<strong>Choose the objective.</strong> Pick Leads or Sales, whichever matches decision 1. Avoid Traffic or Engagement if what you want is customers.",
   "<strong>Set the budget and schedule.</strong> Start with one campaign and a budget that can realistically buy about 50 results a week. Plan to run it for at least seven days.",
   "<strong>Set the audience.</strong> Add location, language and a minimum age. Leave Advantage+ audience on, and add a customer list as a suggestion if you have one.",
   "<strong>Leave placements on automatic,</strong> unless you have a clear reason not to.",
   "<strong>Build the form or landing page.</strong> For instant forms, choose \"Higher intent\" and add one or two qualifying questions. For a website, make sure the page loads fast on a phone and fires the conversion event.",
   "<strong>Add three to five creatives.</strong> Vertical video, captions on, and the hook in the first second or two. Make Arabic and English versions if your audience uses both.",
   "<strong>Check the creative settings, then publish.</strong> More on that in the Bonus Tip below."]],

 ['h2', toc[6][0], toc[6][1]],
 ['p', "Both platforms need data before delivery settles. Meta calls this the learning phase. " + a('Its help centre', META_LEARN) + " says an ad set usually leaves it after about 50 optimisation events in the week after its last significant edit."],
 ['p', a("TikTok's help page", TT_LEARN) + ", updated June 2026, says volatility usually starts to fall after about 25 results or seven days. Its FAQ calls 50 conversions the strongest sign that the phase is over."],
 ['p', "That gives you a simple budget check. Take your expected cost per result and multiply it by 50. That's roughly what one ad set needs in a week. TikTok's own advice is close: a budget about 50 times your target cost per action."],
 ['code', [
   "Expected cost per lead: AED 80",
   "Results needed per week: 50",
   "Weekly budget per ad set: AED 80 × 50 = AED 4,000"]],
 ['cite', "Illustrative example. Use your own cost per result."],
 ['p', "If you can't afford that, don't split the money further. Use fewer ad sets, or optimise for an event that happens more often."],
 ['p', "Then wait. Pausing, big budget jumps and new creative can all restart learning, on both platforms."],
 ['p', "<strong>Give it a week. It's the one thing I'd tell a friend running their first ad tomorrow.</strong>"],

 ['h2', toc[7][0], toc[7][1]],
 ['p', "The ad platform will tell you it's working. That's its job. Your job is to check."],
 ['ul', [
   "<strong>Tag every ad link</strong> with UTM parameters, so GA4 and your CRM can see which campaign each lead came from. My " + a('free UTM builder', SITE + '/ai-tools/utm-builder/') + " does this in a few seconds.",
   "<strong>Compare the platform's lead count</strong> with what your CRM or call centre records. Look at cost per booked appointment or sale, not cost per lead.",
   "<strong>Send the outcome back</strong> where you can. Meta's Conversions API can carry offline and CRM events, such as a qualified lead.",
   "<strong>Watch for reporting changes.</strong> From 12 November 2026, the Meta Pixel started measuring some conversions on the customer's device, switched on by default outside the EU and UK. As " + a('Stape points out', STAPE) + ", more attributed conversions doesn't necessarily mean more real ones."]],
 ['p', "<strong>If the platform says things got better and the CRM says nothing changed, believe the CRM.</strong>"],

 ['h2', toc[8][0], toc[8][1]],
 ['p', "Paid social isn't the answer to everything. Here's where I've seen it struggle."],
 ['ul', [
   "<strong>Small budgets.</strong> If an ad set can't reach about 50 results a week, it often shows \"Learning limited\" in Ads Manager. You can optimise for a more frequent event, but that's a weaker signal.",
   "<strong>Long or offline sales cycles.</strong> If the real result happens weeks later on a phone call, the platform learns from the form, not the customer. Feed CRM outcomes back, or accept the lag.",
   "<strong>Regulated categories.</strong> Healthcare ads in the UAE have to follow the health authorities' advertising rules. I covered some of this in my post on " + a('digital marketing for doctors', SITE + '/digital-marketing-for-doctors/') + ".",
   "<strong>Less control.</strong> With Advantage+ audience on, Meta treats most of your targeting as a suggestion. Some practitioners still prefer tighter control for niche B2B or very local audiences, and that's a fair view. Test it rather than assume."]],
 ['tip', "Bonus Tip: check what Meta's AI is allowed to change", "Before you publish, open each ad's creative settings and review the Advantage+ creative enhancements. " + a("Meta's help page", META_CREATIVE) + " says some enhancements may be on by default. In healthcare, an automatic text tweak can turn a careful line into a claim you're not allowed to make. Turn off anything you wouldn't sign off yourself."],
 ['note', 'What to do on Monday', 'ul', [
   "Open Events Manager and confirm you're tracking the real result, not a click.",
   "Count your ad sets. If the budget can't buy about 50 results a week for each, merge them.",
   "Switch lead forms to \"Higher intent\" and add one or two qualifying questions.",
   "Add three to five creatives, in every language your customers use.",
   "Write down today's date, and don't touch anything for seven days."]],

 ['h2', toc[9][0], toc[9][1]],
 ['h3s', 'How much do paid social ads cost?'],
 ['p', "There's no fixed price, because you bid in an auction and costs change by market, audience and season. A useful starting budget is one that can buy about 50 of your chosen results in a week. If a lead costs AED 80, that's around AED 4,000 a week for one ad set. TikTok suggests a budget about 50 times your target cost per action."],
 ['h3s', 'Is boosting a post the same as running an ad?'],
 ['p', "Not quite. Boosting promotes a post you've already published, with a few simple targeting and budget choices. Running an ad in Meta Ads Manager or TikTok Ads Manager lets you choose the objective, the conversion event, the lead form and several creatives. If you want leads or sales, Ads Manager gives you far more control over what you're paying for."],
 ['h3s', 'How long do paid social ads take to work?'],
 ['p', "Plan for at least seven days before judging a new campaign. Meta says an ad set usually leaves the learning phase after about 50 optimisation events in a week. TikTok says volatility usually falls after about 25 results or seven days. Results during learning are often unstable, so avoid pausing or making big edits in that first week."],
 ['h3s', 'Should I run Meta ads or Google Ads?'],
 ['p', "They do different jobs, so many businesses run both. " + a('Google Ads', SITE + '/customer-match-ip-timestamp/') + " catches people who are already searching for what you offer. Meta and TikTok reach people who aren't searching yet, which creates new demand. If your budget is small and people already search for your service, start with search, then add paid social to grow demand."],
 ['h3s', 'Do I need the Meta Pixel to run social ads?'],
 ['p', "You can run instant-form lead ads without a website pixel, but you need tracking to optimise for anything that happens on your site. Meta recommends pairing the Pixel with the Conversions API. On TikTok, a Pixel or Events API setup is required for its website conversions objective. Either way, test your events before you spend."],
 ['cta', "What was the first paid social campaign you ran, and what do you wish you'd known before it went live?", "If you try the launch sheet, or if it doesn't work the way I described, write to me. I'd genuinely love to hear how it goes.", 'Get in touch &rarr;', SITE + '/contact/'],
]
json.dump(b, open(sys.argv[1], 'w'), ensure_ascii=True)
