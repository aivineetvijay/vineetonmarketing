"""Builds content/essays/zero-click-search.json from the review doc "Zero-click search: blog draft for review" (10 Dec 2026).
Usage: python3 zero-click-search.py <out.json>"""
import json, sys

def a(text, href):
    return '<a href="%s">%s</a>' % (href, text)

SITE = 'https://vineetonmarketing.com'
SPARKTORO = 'https://sparktoro.com/blog/in-2026-less-than-one-third-of-google-searches-still-send-a-click/'
PPCLAND = 'https://ppc.land/zero-click-search/'
AHREFS = 'https://ahrefs.com/blog/ai-overviews-reduce-clicks-update/'
BRIGHTEDGE = 'https://www.brightedge.com/resources/weekly-ai-search-insights/healthcare-ai-evolution-google-2023-2025'
SEER = 'https://www.seerinteractive.com/insights/zero-click-search-paid-strategy'
SEL = 'https://searchengineland.com/google-zero-click-searches-2026-study-479717'
AIO = SITE + '/rank-in-ai-overviews/'

toc = [
    ['What is zero-click search, in plain language?', 'what-is-zero-click'],
    ['How many searches end without a click?', 'how-many'],
    ['What happened when Google quoted us', 'reem-story'],
    ['The Click Triage: Answer, Shortlist, Book', 'click-triage'],
    ['How to get cited on Answer queries', 'answer-queries'],
    ['How to protect the click on Shortlist and Book queries', 'protect-the-click'],
    ['How do you measure zero-click success?', 'measure'],
    ['Where this breaks', 'limits'],
    ['Frequently asked questions', 'faq'],
]

b = [
 ['p', "<strong>A blog post we published at Reem Hospital in Abu Dhabi, about a weight-loss medication, won a featured snippet in Google. By March 2026, its impressions were up 255% on March 2025, from almost nothing. Clicks were up 80%. Good news. But look at the gap between those two numbers. That gap is zero-click search: a search that ends on Google, without a visit to any website. You can't win every click back, and you shouldn't try. Sort your queries into Answer, Shortlist and Book, and fight only where the click still pays.</strong>"],
 ['p', "That's the short answer. Here's the story behind it, what the numbers really say, and the simple framework I now use to decide which clicks are worth fighting for."],
 ['box', 'Key takeaways', 'ul', [
   "A zero-click search ends on the results page with no visit to any website, because Google or its AI answer has already given the searcher what they needed.",
   "SparkToro's 2026 study puts US zero-click searches at 68%. A desktop-only panel put it at 22.4%. The gap comes from definitions and devices, not behaviour.",
   "Ahrefs found that an AI Overview cuts the click-through rate of the top-ranking page by about 58%, based on December 2025 data.",
   "Not every query loses its click. The Click Triage sorts queries into Answer, Shortlist and Book, and gives each group a different goal.",
   "Measure zero-click success with impressions, AI citations and branded search alongside traffic, not organic sessions alone."]],
 ['toc', 'In this article', toc],

 ['h2', toc[0][0], toc[0][1]],
 ['p', "A zero-click search is a search that ends on the results page. Someone types a question, reads the answer Google shows them, and leaves without visiting any website."],
 ['p', "You've done it yourself. \"Time in Tokyo.\" \"Dubai Mall opening hours.\" \"How many calories in a banana.\" Google answers, and you move on."],
 ['p', "Several features cause it: featured snippets (the boxed answer at the top), knowledge panels, the local map pack, People Also Ask, and now Google's " + a('AI Overviews', AIO) + ", the AI-written summary at the top of many results pages."],
 ['p', "<strong>Zero-click isn't new. AI just made it much bigger.</strong>"],

 ['h2', toc[1][0], toc[1][1]],
 ['p', "It depends on who's counting, and that matters more than most posts admit."],
 ['ul', [
   a("SparkToro's June 2026 study", SPARKTORO) + " of Similarweb panel data found 68.01% of US Google searches ended without a click between January and April 2026.",
   "The Datos and SparkToro State of Search report put the US figure at 22.4% for March 2026, using a desktop-only panel. " + a('PPC Land', PPCLAND) + " puts the gap down to definitions, device mix and panel make-up, not a change in behaviour.",
   a('Ahrefs found', AHREFS) + " that when an AI Overview appears, the top-ranking page gets about 58% fewer clicks than expected, based on December 2025 data."]],
 ['p', "So which number is right? Both, for what they measure. The 68% study covers desktop and mobile, and counts a follow-up search as no click. The 22.4% figure comes from desktop only."],
 ['p', "Here's the thing: you don't need the industry number. You need your own. Google Search Console shows impressions and clicks for every query you appear for, and that's where the real story sits."],

 ['h2', toc[2][0], toc[2][1]],
 ['p', "When I was a digital marketer at Reem Hospital in Abu Dhabi, we published a blog post answering the questions people were searching about a weight-loss medication. Not a service page. Not a landing page. A plain, helpful blog post with a named writer and a consultant reviewer."],
 ['p', "Then Google started quoting it in a featured snippet, the answer box at the top of the results page."],
 ['p', "Impressions moved first. Comparing March 2026 with March 2025, they rose 255%, from almost nothing. Clicks followed, up 80%."],
 ['p', "Was I happy? Of course. But impressions grew more than three times faster than clicks. Google was showing our answer to far more people, and most of them got what they needed without visiting."],
 ['p', "Why did Google pick that post? I've covered that in my guide to " + a('ranking in AI Overviews', AIO) + ". The short version: the answer sat directly under a heading that matched the question."],
 ['p', "<strong>For some queries, being seen is the win. For others, a citation without a click is worth very little.</strong>"],
 ['p', "That's when I stopped treating every query the same way."],

 ['h2', toc[3][0], toc[3][1]],
 ['p', "The Click Triage sorts every query into one of three groups, based on what the searcher needs next. Each group gets a different goal."],
 ['callout', 'Framework', 'The Click Triage', 'ol', [
   "<strong>Answer queries</strong> need a fact or an explanation. The click is mostly gone. Your goal is to be the source Google quotes.",
   "<strong>Shortlist queries</strong> compare options, costs or providers. AI can summarise them, but people still want detail. Your goal is to give them a reason to click.",
   "<strong>Book queries</strong> are ready to act: \"near me\", a brand name, \"book appointment\". The click still exists. Your goal is to protect it.",
   "<strong>Sort before you write.</strong> Tag every query on your keyword list with one of the three before you brief a single page."]],
 ['table', ['Query type', 'Healthcare example', 'What happens to the click', 'What to optimise'], [
   ['<strong>Answer</strong>', '"What is a gastric sleeve?", "symptoms of low vitamin D"', 'Mostly answered on Google', 'A clear answer first, named author and reviewer, being the quoted source'],
   ['<strong>Shortlist</strong>', '"Gastric sleeve cost in Abu Dhabi", "best orthopaedic hospital in Dubai"', 'Partly answered; people still compare', "Price ranges, doctor profiles, comparisons, tools an AI summary can't hold"],
   ['<strong>Book</strong>', '"Dermatologist near me", "[hospital name] cardiology appointment"', 'The click still happens', 'Google Business Profile, location pages, booking flow, paid search']]],
 ['cite', "Source: author's framework. Example queries are illustrative."],
 ['p', "Why does this split work? Because Google already sorts healthcare queries this way. " + a('BrightEdge tracked healthcare searches', BRIGHTEDGE) + " every December from 2023 to 2025. AI Overviews on local \"near me\" searches fell from 100% to 0%. On treatment and procedure searches, they rose from 45% to 100%."],
 ['p', "<strong>Google already sorts your queries. You should too.</strong>"],

 ['h2', toc[4][0], toc[4][1]],
 ['p', "For Answer queries, stop judging success by clicks. Your goal is to be the source Google quotes. I've covered the full method, the LIFT test, in my guide to " + a('ranking in AI Overviews', AIO) + ". Here's the short version:"],
 ['ol', [
   "<strong>Lead with the answer.</strong> The first sentence under every heading answers that heading.",
   "<strong>Make every section stand alone.</strong> Name the subject. Never write \"as mentioned above\".",
   "<strong>Format for lifting.</strong> Question headings, short lists, one-sentence answers.",
   "<strong>Show who's behind it.</strong> A named author, a qualified reviewer and visible dates. In healthcare, the reviewer matters.",
   "<strong>Check what's already quoted.</strong> Search the query, read the AI Overview, and write the sentence it's missing."]],
 ['p', "For the on-page details that still matter (and the ones that don't), see " + a('on-page SEO for AI search', SITE + '/on-page-seo-ai-search/') + "."],
 ['p', "<strong>On Answer queries, the impression is the product.</strong>"],

 ['h2', toc[5][0], toc[5][1]],
 ['p', "These are the queries that pay the bills, so this is where you fight."],
 ['p', "For <strong>Shortlist</strong> queries:"],
 ['ul', [
   "Publish what an AI summary can't hold neatly: price ranges (where your regulator allows it), named doctors, waiting times, what's included.",
   "Build comparison pages and simple tools. A cost estimator or a checker gives people a reason to visit.",
   "Make the next step obvious: a WhatsApp button, a call-back form, a clear \"book a consultation\"."]],
 ['p', "For <strong>Book</strong> queries:"],
 ['ul', [
   "Treat your Google Business Profile as a second homepage. For \"near me\" searches, it's often the only thing people see.",
   "Build a proper location page for every branch and a profile page for every doctor.",
   "Run paid search on your brand and your top service terms. On Book queries, the paid result is often where the click lands."]],
 ['p', "I walk through how I set this up for a doctor from scratch in " + a('digital marketing for doctors', SITE + '/digital-marketing-for-doctors/') + "."],
 ['quote', "Give up the click on Answer queries. Never give it up on Book queries.", ''],

 ['h2', toc[6][0], toc[6][1]],
 ['p', "You measure it with a few numbers that sit next to traffic, not instead of it."],
 ['table', ['Metric', 'What it tells you'], [
   ['<strong>Impressions by query group (Search Console)</strong>', 'How often Google shows you, even when nobody clicks'],
   ['<strong>AI Overview citations</strong>', "Whether you're the source Google quotes on Answer queries"],
   ['<strong>Branded search impressions and clicks</strong>', 'Whether being seen is turning into people looking for you by name'],
   ['<strong>Clicks and enquiries from Book queries</strong>', "Whether you're protecting the clicks that convert"]]],
 ['p', a('Seer Interactive suggests', SEER) + " a monthly branded search report in Search Console as its own KPI. Rising branded searches alongside rising direct traffic is the sign your impressions are doing their job."],
 ['p', "In Search Console, use a regex filter to split your queries into the three groups, then compare impressions and clicks month on month. At Reem, the impressions line moved before the clicks line. If I'd only watched sessions, I'd have missed the first half of the story."],
 ['p', "I've written more on what's worth tracking in " + a('what is an AI visibility score', SITE + '/ai-visibility-score/') + "."],

 ['h2', toc[7][0], toc[7][1]],
 ['p', "The Click Triage isn't perfect. Here's where it struggles."],
 ['ul', [
   "<strong>Search Console doesn't separate AI Overviews.</strong> You see total impressions and clicks, so you need a rank tracker or manual checks to know when you're cited.",
   "<strong>Queries move between groups.</strong> Google already reversed itself on local healthcare searches once. Recheck your tags every quarter.",
   "<strong>AI Mode could change the maths.</strong> SparkToro found only 0.34% of searches went to AI Mode in early 2026, but Google said at I/O 2026 that it had passed " + a('1 billion monthly users', SEL) + ".",
   "<strong>Impressions aren't revenue.</strong> A citation builds familiarity. If branded searches and enquiries don't rise too, something else is broken."]],
 ['note', 'What to do on Monday', 'ul', [
   "Export your top 200 queries from Search Console for the last three months.",
   "Tag each one Answer, Shortlist or Book.",
   "For Answer queries, check whether an AI Overview appears and who it quotes.",
   "For Book queries, check your Google Business Profile and your brand paid search coverage.",
   "Set up a monthly report: impressions and clicks by group, plus branded search."]],
 ['tip', 'Bonus Tip: search your own answers', "Once a month, type your five most important Answer queries into Google in an incognito window and screenshot the AI Overview. Note who's quoted. It takes ten minutes, and it's the quickest free way to see what Search Console won't show you."],

 ['h2', toc[8][0], toc[8][1]],
 ['h3s', 'Is zero-click search the same as AEO or GEO?'],
 ['p', "No. Zero-click search describes what searchers do: they get an answer without visiting a website. AEO (answer engine optimisation) and GEO (generative engine optimisation) describe what marketers do about it: shaping content so search features and AI answers quote it accurately. Zero-click is the behaviour. AEO and GEO are two names for the response to it."],
 ['h3s', 'Can I stop Google from showing my content without a click?'],
 ['p', "Yes, but it usually costs more than it saves. Google's nosnippet and max-snippet controls limit how much of a page can appear in search results, and Google says they also apply to its AI features. Use them and you may lose the visibility without getting the click back. Keep them for content that genuinely loses its value once summarised."],
 ['h3s', 'Do zero-click searches affect Google Ads?'],
 ['p', "Yes, though less than organic results. On many commercial searches, ads still sit above or beside the AI answer, and Google has started placing ads inside AI Overviews in some markets. SparkToro's 2026 study counts ad clicks as clicks. Watch your brand and booking terms most closely, because that's where paid clicks protect revenue."],
 ['h3s', 'Does zero-click search apply to ChatGPT and Perplexity?'],
 ['p', "Yes, even more so. AI assistants such as ChatGPT and Perplexity are built to answer inside the chat, so most conversations end without a visit to any website. They do show source links, and being cited can still lead to searches for your brand later. The same rule applies: get quoted on questions, and give people a reason to visit when they're ready to act."],
 ['h3s', 'Are calls and direction requests from Google zero-click searches?'],
 ['p', "It depends who's counting. SparkToro's 2026 study counts clicks to Google properties such as Maps as clicks. But in your own analytics, a patient who taps \"Call\" or \"Directions\" on your Google Business Profile never reaches your website. Track those calls and direction requests as conversions, so your best local searches don't disappear from your reports."],
 ['cta', "Have you seen impressions climb while clicks stayed flat? And did you find a way to show your boss or client it was still working?", "If you try the Click Triage, or if it doesn't work the way I described, write to me. I'd genuinely love to hear how it goes.", 'Get in touch &rarr;', SITE + '/contact/'],
]
json.dump(b, open(sys.argv[1], 'w'), ensure_ascii=True)
