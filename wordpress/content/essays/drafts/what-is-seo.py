"""Builds content/essays/what-is-seo.json from the approved review doc (2 Nov 2026).
Usage: python3 what-is-seo.py <out.json>"""
import json, sys

def a(text, href):
    return '<a href="%s">%s</a>' % (href, text)

SITE = 'https://vineetonmarketing.com'
GOOGLE = 'https://developers.google.com/search/docs/fundamentals/seo-starter-guide'
AHREFS = 'https://ahrefs.com/blog/what-is-seo/'
AHREFS_TIME = 'https://ahrefs.com/blog/how-long-does-seo-take/'
SEMRUSH = 'https://www.semrush.com/blog/what-is-seo/'
SEL = 'https://searchengineland.com/guide/what-is-seo'

toc = [
    ['What is SEO, in plain language?', 'what-is-seo'],
    ['How do search engines work?', 'how-search-works'],
    ['The four questions every website has to pass', 'four-questions'],
    ['What is the difference between SEO and paid ads?', 'seo-vs-paid-ads'],
    ['What is SEO in digital marketing?', 'seo-in-digital-marketing'],
    ['How long does SEO take?', 'how-long'],
    ['Does SEO still matter with AI answers?', 'ai-answers'],
    ['Where to start this week, and when not to', 'where-to-start'],
    ['Frequently asked questions', 'faq'],
]

b = [
 ['p', "<strong>A healthcare client once asked me, \"Why am I not on Google?\" So we searched together, using the words a patient would type. Their site wasn't using those words. That is SEO in one small moment. SEO, or search engine optimisation, is the work of helping search engines find and understand your website, and helping people choose it, so you appear in search results without paying for each click.</strong>"],
 ['p', "That's the short answer. Here's what that search taught us, how SEO actually works, and what you can do about it this week."],
 ['box', 'Key takeaways', 'ul', [
   "SEO stands for search engine optimisation. It helps your website appear in unpaid search results when people look for what you offer.",
   "Search engines work in three stages: they crawl pages, store them in an index, and rank the best matches for each search.",
   "Every website has to pass four questions: can search engines find you, understand you and trust you, and will people choose you?",
   "Paid ads buy visibility straight away and stop when you stop paying. SEO builds more slowly, and the work keeps paying back."]],
 ['toc', 'In this article', toc],

 ['h2', toc[0][0], toc[0][1]],
 ['p', "SEO is the work of making your website easier to find in search engines, without paying for the placement. Those unpaid listings are called organic results."],
 ['p', "Picture a receptionist in a huge building. To send you to the right office, the receptionist has to know the office exists, know what it does and believe it's any good. Then you still have to like the look of it when you arrive. A search engine is that receptionist, working at enormous scale."],
 ['p', "That brings me back to my client. Their site described its services in the organisation's own language. Patients searched in theirs. When we typed a patient's search into Google together and looked at who appeared, the problem was right there on the screen. So we rewrote the pages using the words patients actually use, and their visibility improved."],
 ['p', "<strong>Write the way your customers search, not the way your organisation talks.</strong>"],

 ['h2', toc[1][0], toc[1][1]],
 ['p', "Search engines work in three stages: crawling, indexing and ranking. " + a('Ahrefs', AHREFS) + " and " + a('Semrush', SEMRUSH) + " both explain it this way."],
 ['ol', [
   "<strong>Crawling.</strong> Automated programs called crawlers follow links across the web to discover pages.",
   "<strong>Indexing.</strong> The search engine stores what it learned about those pages in a huge database called the index. Not every page gets in.",
   "<strong>Ranking.</strong> When someone searches, the search engine's algorithms choose and order the results from the index."]],
 ['p', "Nobody outside Google knows the full ranking formula. " + a("Google's SEO Starter Guide", GOOGLE) + " says so itself: \"There are no secrets here that'll automatically rank your site first in Google (sorry!).\""],
 ['p', "<strong>Be careful with anyone who guarantees you the number one spot.</strong>"],

 ['h2', toc[2][0], toc[2][1]],
 ['p', "SEO gets simpler when you treat it as four questions, asked in order. I call this the Four-Question Test."],
 ['callout', 'Framework', 'The Four-Question Test', 'ol', [
   "<strong>Find:</strong> Can search engines reach your pages?",
   "<strong>Understand:</strong> Can they tell what each page is about and who it's for?",
   "<strong>Trust:</strong> Do other credible sources vouch for you?",
   "<strong>Choose:</strong> When your page appears, will a real person pick it?"]],
 ['p', "You'll often hear about three types of SEO: technical, on-page and off-page. They fit the same test, as this made-up ear, nose and throat (ENT) clinic in Dubai shows."],
 ['table', ['Question', 'Type of SEO', 'What you do', 'Example: a made-up ENT clinic'], [
   ['<strong>Find</strong>', 'Technical SEO', "Link to your important pages and don't block them.", 'The ENT page is linked from the main menu, so crawlers can reach it.'],
   ['<strong>Understand</strong>', 'On-page SEO', "Use your customers' words in clear titles, headings and body text.", 'The page uses the everyday words patients type, as well as the medical terms.'],
   ['<strong>Trust</strong>', 'Off-page SEO', 'Earn backlinks, which are links from other websites to yours, plus mentions and reviews.', "A respected local publication links to the clinic's guide for patients."],
   ['<strong>Choose</strong>', 'On-page SEO', 'Write a title and description that match what the searcher wants.', "The search result names the service and the area, so a patient knows it's relevant."]]],
 ['cite', "Source: author's framework. The clinic is illustrative and not a real business."],
 ['p', "If you only have time for one, start with Understand. Google says useful, compelling content will likely influence your presence in search more than anything else in its guide. It's also where my client's problem was."],
 ['quote', "A page has to be found before it can be trusted, and trusted before it can be chosen.", ''],
 ['p', "To go further on helping machines understand you, read my post on " + a('schema markup', SITE + '/schema-markup-ai-visibility/') + "."],

 ['h2', toc[3][0], toc[3][1]],
 ['p', "SEO earns your place in the unpaid results. Paid ads buy a place, and you're usually charged each time someone clicks."],
 ['table', ['SEO', 'Paid ads'], [
   ['No charge per click, but the work costs time or money', 'You pay for each click, on top of creating the ads'],
   ['Usually takes weeks to months', 'Can start almost immediately'],
   ['Can keep working after the work is done, with upkeep', 'Stops when you stop paying'],
   ['Suits long-term growth and research-stage questions', 'Suits launches, promotions and testing offers']]],
 ['cite', "Source: " + a('Semrush, What is SEO?', SEMRUSH) + ", July 2026, reworded by the author."],
 ['p', "So is SEO free? " + a('Ahrefs', AHREFS) + " calls SEO traffic free. " + a('Search Engine Land', SEL) + " says it isn't, because the work takes time and money. I think both are right. The click is free. Earning the click isn't."],
 ['p', "I work across paid media and SEO, so I don't need one to win. If you need enquiries this month, ads will get you there sooner. If you want to be found in two years' time, start SEO now."],
 ['p', "<strong>Ads rent you attention. SEO builds something you keep, as long as you look after it.</strong>"],

 ['h2', toc[4][0], toc[4][1]],
 ['p', "In digital marketing, SEO is the channel that reaches people who are already looking for what you offer. Paid ads, social media and email reach the people you choose. Search engine optimisation catches people at the moment they search."],
 ['p', "It works best alongside the other channels. Content gives SEO something to rank. Ads show you quickly which words bring enquiries, so you know which pages to build first."],
 ['p', "That's how I plan it. When I built " + a("a doctor's digital marketing plan", SITE + '/digital-marketing-for-doctors/') + ", SEO was one part of the path to a booked appointment, next to the booking page, paid media and reviews. It wasn't a separate project."],

 ['h2', toc[5][0], toc[5][1]],
 ['p', "Expect to wait a few weeks before judging a change, and often three to six months before seeing meaningful results."],
 ['p', "Google says some changes take effect within hours and others take several months. It suggests waiting a few weeks to assess your work. " + a('Ahrefs polls', AHREFS_TIME) + " with 3,680 responses put the typical wait at three to six months, and Search Engine Land adds that competitive keywords often take longer."],
 ['p', "Treat that as a rough guide, because a poll collects opinions and doesn't measure results."],

 ['h2', toc[6][0], toc[6][1]],
 ['p', "Yes, SEO still matters, but ranking first no longer guarantees you'll be seen."],
 ['p', "Google's AI Overviews put a written summary above the results for some searches, and tools like <a href=\"https://vineetonmarketing.com/businesses-in-chatgpt/\">ChatGPT</a> answer questions directly. Showing up in those answers is often called generative engine optimisation, or GEO."],
 ['p', a('Semrush', SEMRUSH) + " (July 2026) found that AI Overviews pulled from Google's top 10 results about 67% of the time. Ahrefs (March 2026) found only 38% of cited pages ranked in the top 10, as I covered in my post on " + a('ranking in AI Overviews', SITE + '/rank-in-ai-overviews/') + ". Those numbers don't match, and different methods are the likely reason. Both are SEO tool companies, but they agree on the direction: ranking helps, and it isn't the whole story."],
 ['p', "I've seen this first-hand. At Reem Hospital in Abu Dhabi, between 2024 and 2025, our pages were cited in AI Overviews next to Cleveland Clinic and government health agencies. We didn't outrank them. We wrote sentences that were easier to quote."],
 ['p', "<strong>The basics that help you rank are mostly the same basics that help you get quoted.</strong>"],

 ['h2', toc[7][0], toc[7][1]],
 ['p', "You can start SEO this week without buying a tool."],
 ['ol', [
   "<strong>Set up Google Search Console.</strong> It's free, and it shows which searches you appear for and how often people click.",
   "<strong>Write down five searches.</strong> Ask your customers what they'd type. Don't guess.",
   "<strong>Run those searches yourself.</strong> Note who appears and what kind of page Google shows. It's the same search I ran with my client.",
   "<strong>Fix one page.</strong> Use your customers' words in the title, the headings and the first paragraph. My " + a('on-page SEO checklist', SITE + '/on-page-seo/') + " covers the rest."]],
 ['p', "If you're a doctor, my post on " + a('digital marketing for doctors', SITE + '/digital-marketing-for-doctors/') + " shows how this fits into a full plan."],
 ['tip', 'Bonus Tip: check whether Google has found you', "Type site:yourdomain.com into Google, using your own domain. If your pages appear, you're in the index. If nothing appears, look for something blocking Google before you touch your content."],
 ['p', "SEO isn't always the right first move, though."],
 ['ul', [
   "<strong>You need enquiries this month.</strong> Start with ads and build SEO alongside them.",
   "<strong>Nobody searches for what you sell yet.</strong> SEO captures existing demand, so you may need to create that demand elsewhere first.",
   "<strong>You're chasing a huge term.</strong> I don't expect this post to outrank Google's own guide for \"what is SEO\". A smaller, more specific search is often the better target."]],
 ['p', "<strong>So that's SEO: help search engines find you, understand you and trust you, then give people a reason to choose you.</strong>"],

 ['h2', toc[8][0], toc[8][1]],
 ['h3s', 'How do I know if my SEO is working?'],
 ['p', "Track what your search results lead to, not just your rankings. Google Search Console shows impressions, clicks, click-through rate and average position. Google Analytics 4 shows organic traffic and conversions, such as form submissions or calls. Compare results with an earlier period, and judge success by enquiries and sales, because a high ranking that brings no customers has little value."],
 ['h3s', 'What is local SEO?'],
 ['p', "Local SEO helps your business appear when people search for something nearby, such as \"vet near me\". Start with a complete Google Business Profile, then collect genuine reviews and keep your business name, address and phone number identical everywhere online. Listings in relevant local directories also help. It matters most for shops, clinics and other businesses with a physical location."],
 ['h3s', 'How many words should a page have for SEO?'],
 ['p', "There is no ideal number. Google says content length alone doesn't matter for ranking, and that there is no magical minimum or maximum word count. Write as much as the reader needs to get the answer, then stop. A short page that answers the question clearly can do better than a long one stuffed with filler."],
 ['h3s', 'How much does SEO cost?'],
 ['p', "It depends on who does the work. Doing it yourself costs mainly time. An " + a('Ahrefs pricing study', AHREFS) + " gives averages of about USD 134 an hour for agencies, USD 122 for consultants and USD 68 for freelancers, plus retainers. Those figures may not match UAE rates, so get local quotes and ask what work is included."],
 ['h3s', 'What is E-E-A-T, and is it a ranking factor?'],
 ['p', "E-E-A-T stands for experience, expertise, authoritativeness and trustworthiness. Google's quality raters use it to assess search results, and trust is the most important part. Google says E-E-A-T itself is not a ranking factor, so there is no score to optimise. Treat it as a guide to good content: show who wrote it, cite sources and get the facts right."],
 ['cta', "What's the one thing about SEO that still doesn't make sense to you?", "Write to me and tell me. And if you try these steps, or if they don't work the way I described, I'd genuinely love to hear how it goes.", 'Get in touch &rarr;', SITE + '/contact/'],
]
json.dump(b, open(sys.argv[1], 'w'), ensure_ascii=True)
