"""Builds content/essays/ai-visibility-score.json from the approved draft (26 Oct 2026).
Usage: python3 ai-visibility-score.py <out.json>"""
import json, sys

def a(text, href):
    return '<a href="%s">%s</a>' % (href, text)

SITE = 'https://vineetonmarketing.com'
GSC = 'https://developers.google.com/search/blog/2026/06/gen-ai-performance-reports'
SPARK = 'https://sparktoro.com/blog/new-research-ais-are-highly-inconsistent-when-recommending-brands-or-products-marketers-should-take-care-when-tracking-ai-visibility/'

toc = [
    ['What is an AI visibility tool, in plain language?', 'what-is-it'],
    ['Three tools, one hospital, three different answers', 'three-tools'],
    ['Why AI visibility became worth measuring in 2026', 'why-2026'],
    ['Why does your AI visibility score change every time you check?', 'why-it-changes'],
    ['What really matters to measure: the PACE check', 'pace'],
    ["How to read Search Console's AI report next to your score", 'search-console'],
    ['Where AI visibility scores break', 'limits'],
    ['Frequently asked questions', 'faq'],
]

b = [
 ['p', "<strong>One afternoon in October, I ran the same hospital website through three AI visibility tools. The first gave it 82 out of 100 and called it \"Strong\". The second gave it 26 and said it was \"Largely absent from AI answers\". The third didn't give a score at all. It counted 25.9K AI responses. So what is an AI visibility score? It's an estimate of how often AI tools like ChatGPT and Google's AI Overviews mention or cite your brand across a sample of questions. The catch is that every tool picks a different sample.</strong>"],
 ['p', "That's the short answer. Here's what each of those three numbers actually measured, why AI visibility became worth tracking this year, and the four things I now check before I trust any score."],
 ['box', 'Key takeaways', 'ul', [
   "An AI visibility score estimates how often AI answers mention or cite your brand across a set of prompts. No AI engine publishes an official one.",
   "Tools sold as \"AI visibility\" measure three different things: readiness (can AI read your site), presence (do answers name you) and footprint (how many answers cite you).",
   "AI answers change with almost every run. Track how often you appear across many prompts and runs, not your position in a single answer.",
   "Use the PACE check: Presence, Accuracy, Citations and Effect. A high score means little if the answer is wrong or nothing reaches your business.",
   "Google Search Console now reports your impressions in AI Overviews and AI Mode. Read it next to any tool score, because it's the only first-party view you get."]],
 ['toc', 'In this article', toc],

 ['h2', toc[0][0], toc[0][1]],
 ['p', "An AI visibility tool checks whether AI assistants mention your brand when people ask questions about your category. That means ChatGPT, Gemini, Perplexity, Microsoft Copilot, Claude, and Google's AI Overviews and AI Mode."],
 ['p', "Most of them work the same way:"],
 ['ol', [
   "The tool sends a list of questions (prompts) to each AI engine, such as \"best hospital for cardiology in Abu Dhabi\".",
   "It reads every answer that comes back.",
   "It records whether your brand was named, where it appeared, and which web pages were cited as sources.",
   "It rolls all of that into one number, usually out of 100. That's your AI visibility score."]],
 ['p', "Think of it as the AI-era cousin of a rank tracker. A rank tracker tells you where you sit in Google's blue links. An AI visibility tool tells you whether you made it into the answer at all."],
 ['p', "<strong>The score is only as good as the questions behind it.</strong>"],

 ['h2', toc[1][0], toc[1][1]],
 ['p', "Back to that afternoon. The site belongs to a multi-specialty hospital in the UAE that I work with, so I'll keep it anonymous. I ran it through two free checkers and Ahrefs on the same day."],
 ['table', ['Tool', 'What it said', 'What it actually measured'], [
   ['<strong>Arobis free checker</strong>', '82/100, "Strong". ChatGPT 81, Gemini 92, Claude 82, Perplexity 90', "<strong>Readiness.</strong> Its own note says the scores come from the site's signals, not live questions to each AI model"],
   ['<strong>Omnibound AI free audit</strong>', 'AI visibility 26/100, "Largely absent". Mention rate 39, recommendation rate 17, across 23 prompts on 4 engines', '<strong>Presence</strong>, from a small prompt sample. It scored "AEO readiness" separately, at 72'],
   ['<strong>Ahrefs Site Explorer</strong>', '25.9K AI responses citing the site, across 1.6K pages', "<strong>Footprint:</strong> how many responses in Ahrefs' own prompt index link to the site"]]],
 ['cite', "Source: author's checks, October 2026. Hospital anonymised."],
 ['p', "So which one was right? In a way, all three. They just answered different questions."],
 ['p', "Arobis asked: <strong>can AI engines read this site?</strong> The answer was yes. But its \"Gemini 92\" had nothing to do with what Gemini actually says about the hospital."],
 ['figure', 'ai-visibility-score-arobis-checker.webp'],
 ['p', "Omnibound asked: <strong>when buyers ask questions, does AI name this hospital?</strong> Across 23 prompts, the hospital was mentioned in 39 percent of answers and recommended in 17 percent. One detail worried me. The tool had filed the hospital as a \"healthcare and pharmaceutical company\". If the category is wrong, the prompts are wrong, and so is the score."],
 ['figure', 'ai-visibility-score-omnibound-audit.webp'],
 ['p', "Ahrefs asked: <strong>across millions of tracked prompts, how often is this site linked?</strong> It doesn't give a score out of 100. And of those 25.9K responses, 21.2K came from Google's AI Overviews and 3.8K from AI Mode. ChatGPT accounted for 467. Google's two AI features made up about 96 percent of the total."],
 ['figure', 'ai-visibility-score-ahrefs-ai-responses.webp'],
 ['p', "That last detail changed how I read the whole thing. Part of it reflects the hospital's real audience, and part reflects Ahrefs' own index, which tracks far more Google searches than ChatGPT prompts. Either way, for this hospital, \"AI visibility\" in that tool is mostly Google visibility."],
 ['p', "<strong>Before you trust a score, find out which question it answered: can AI read you, does AI mention you, or does AI cite you?</strong>"],

 ['h2', toc[2][0], toc[2][1]],
 ['p', "People have talked about AI search for two years. Three things made it a real metric this year."],
 ['ul', [
   "<strong>Google started reporting it.</strong> On 3 June 2026, Google launched " + a('Search Generative AI performance reports', GSC) + " in Search Console. By August they had reached every property. For the first time, you can see impressions in AI Overviews and AI Mode separately from blue-link results.",
   "<strong>The answer is now the shelf.</strong> When someone asks AI for the best hospital or the best clinic, the shortlist forms inside the answer. If you're not in it, you don't get considered, even if you rank on page one.",
   "<strong>Clients ask for it.</strong> On my accounts, an AI visibility number now sits in the monthly report next to rankings and traffic."]],
 ['p', "There's a fair counter-argument. Most discovery still happens in classic search, and AI assistants are still a smaller share of it. I agree. That's exactly why AI visibility belongs next to your <a href=\"https://vineetonmarketing.com/what-is-seo/\">SEO reporting</a>, not instead of it."],

 ['h2', toc[3][0], toc[3][1]],
 ['p', "Because AI answers aren't fixed. Ask the same question twice and you can get two different lists."],
 ['p', "The clearest evidence comes from " + a('SparkToro and Gumshoe.ai', SPARK) + ". Volunteers ran 12 recommendation prompts 60 to 100 times each, 2,961 runs in total, published in early 2026. ChatGPT and Google's AI returned the same list of brands less than 1 time in 100. The same list in the same order came up less than 1 time in 1,000."],
 ['p', "But there was a pattern underneath. Brands that are genuinely strong in a category kept showing up in a large share of answers, however the question was worded."],
 ['p', "So two things follow:"],
 ['ul', [
   "<strong>Position is mostly noise.</strong> \"We're number two in ChatGPT\" is true for one run, on one day.",
   "<strong>Frequency is the signal.</strong> How often you appear across many prompts and many runs is the number worth trending."]],
 ['p', "That's why most tools report a <strong>mention rate</strong>. Here's the working, with illustrative numbers:"],
 ['code', [
   "Mention rate = answers that name you ÷ answers checked × 100",
   "",
   "50 prompts × 4 engines × 3 runs = 600 answers",
   "Your brand is named in 150 of them",
   "Mention rate = 150 ÷ 600 × 100 = 25%"]],
 ['cite', "Illustrative example, not client data."],
 ['p', "Some tools then weight it by position, so an early mention counts for more than a late one. That's useful, as long as you know the tool is doing it."],
 ['p', "Scores also move for reasons that have nothing to do with your brand: a different prompt set, a model update, a different country or language, or the user's chat memory."],
 ['p', "<strong>A score from 23 prompts is a snapshot. A score from hundreds of prompts, run again and again, is a trend.</strong>"],

 ['h2', toc[4][0], toc[4][1]],
 ['p', "One number can't tell you whether AI is helping or hurting your brand. So I now look at four things, in this order."],
 ['callout', 'Framework', 'The PACE check', 'ol', [
   "<strong>Presence.</strong> How often are you mentioned across a fixed set of prompts that you chose? Track the mention rate per engine and per topic, for example treatments, symptoms, \"best hospital for\" and doctor names.",
   "<strong>Accuracy.</strong> When AI talks about you, is it right? Check specialities, locations, doctor names and opening hours. In healthcare, a wrong answer can be worse than no answer.",
   "<strong>Citations.</strong> Which sources does AI use when it describes you: your own pages, or directories, news sites and competitors? This tells you what to fix, and where.",
   "<strong>Effect.</strong> Does anything reach the business? Look at AI impressions in Search Console, AI referrals in Google Analytics 4 (GA4), and your branded search trend."]],
 ['p', "Presence is the score most tools sell. The other three are where the decisions come from."],
 ['p', "Accuracy is the one I'd never skip. If AI gets your basic facts wrong, clear structured data on your own site is one of the first fixes. I explain how in " + a("Schema is your website's resume.", SITE + '/schema-markup-ai-visibility/') + " For ChatGPT, you can now also claim and correct your " + a('ChatGPT business profile', SITE + '/businesses-in-chatgpt/') + "."],
 ['table', ['What the dashboard shows', "What I'd look at instead"], [
   ['One score out of 100', 'Mention rate, split by engine and by topic'],
   ['"We rank number two in ChatGPT"', 'Share of answers you appear in, over many runs'],
   ['A readiness score per engine', 'A technical checklist, not a visibility metric'],
   ['Total AI responses', 'Which pages are cited, and for which topics'],
   ['"The score went up"', 'Whether AI impressions, AI referrals or branded searches moved too']]],
 ['quote', "A readiness score tells you the door is open. It doesn't tell you anyone walked through it.", ''],

 ['h2', toc[5][0], toc[5][1]],
 ['p', "Google's generative AI report in Search Console is the only first-party AI visibility data you'll get, so use it as your anchor."],
 ['p', "It shows your impressions in AI Overviews and AI Mode, with a separate view for Discover. You can break it down by pages, countries, devices and dates, with data starting from 18 May 2026. It doesn't show the queries behind those impressions or the clicks they produced. The report also won't appear until your site has enough AI impressions."],
 ['p', "Here's how I use it alongside a tool score:"],
 ['ul', [
   "<strong>Export the pages with AI impressions.</strong> Compare them with the pages your tool says are cited. Where both agree, you can trust the picture.",
   "<strong>Filter by country.</strong> Many tools run their prompts for a single market. If your patients or customers are in the UAE, look at UAE impressions.",
   "<strong>Watch the trend after a change.</strong> Publish or fix a page, then look at its AI impressions over four to eight weeks, not day by day.",
   "<strong>Label it honestly.</strong> Impressions aren't clicks, and they aren't revenue. Say so in the report."]],
 ['p', "It only covers Google. For ChatGPT, Perplexity and Copilot you still need a tool, plus the AI referral traffic you can see in GA4."],
 ['p', "If Google's AI features matter most to you, as they did for the hospital above, my notes on " + a('how to rank in AI Overviews', SITE + '/rank-in-ai-overviews/') + " are the next read."],

 ['h2', toc[6][0], toc[6][1]],
 ['p', "I still use these tools. But I want to be clear about what they can't do."],
 ['ul', [
   "<strong>There's no standard.</strong> Every vendor uses its own prompts, engines and formula. You can't compare a score from one tool with a score from another, and published \"good score\" bands are guesses.",
   "<strong>The prompts may not be your customers' prompts.</strong> Check the language, the market and the category the tool assumed. One of mine filed a hospital as a pharmaceutical company.",
   "<strong>Small samples swing.</strong> A score built on 20 or 30 prompts can jump without anything changing on your site.",
   "<strong>Readiness isn't visibility.</strong> A site that AI can read easily can still be left out of the answers.",
   "<strong>A score isn't an outcome.</strong> None of these numbers tells you whether a patient booked or a customer bought."]],
 ['p', "So when a CMO asks for \"our AI visibility score\", I give them three things instead: the mention rate trend from one tool with a fixed prompt set, the Search Console AI impressions trend, and any accuracy problem we found."],
 ['tip', 'Bonus Tip: write your own 20 prompts', "Before you pay for any tool, write 20 questions your customers actually ask, in their words and their languages. For the UAE, that often means English and Arabic. Run each one in ChatGPT, Gemini and Perplexity while logged out, three times, and note who gets named. It takes an afternoon, and it gives you a baseline to judge any vendor's score against."],
 ['note', 'What to do on Monday', 'ul', [
   "Run your brand through two tools and write down what each one actually measures.",
   "Open the generative AI report in Search Console and export the pages with AI impressions.",
   "Pick 20 to 50 prompts by topic, and keep them fixed for a quarter.",
   "Read five AI answers about your brand and note any factual errors.",
   "Publish an llms.txt file that points AI tools to the pages you want them to use. My free " + a('llms.txt generator', SITE + '/ai-tools/llms-txt-generator/') + " builds one.",
   "Add AI referrals (chatgpt.com, perplexity.ai, gemini.google.com, copilot.microsoft.com) as their own channel group in GA4."]],

 ['h2', toc[7][0], toc[7][1]],
 ['h3s', 'What is a good AI visibility score?'],
 ['p', "There's no universal benchmark, because every tool uses its own prompts, engines and formula. A good score is one that's rising against your own baseline, and against competitors measured in the same tool with the same prompts. Comparing your score in one tool with a number from another tool tells you very little."],
 ['h3s', 'Can I check my AI visibility for free?'],
 ['p', "Yes. Free checkers give you a quick snapshot, and Google Search Console's generative AI report shows your impressions in AI Overviews and AI Mode at no cost. You can also run your own prompts by hand. Read the small print on free checkers, because many measure readiness or use very small prompt samples."],
 ['h3s', 'Is AI visibility the same as GEO?'],
 ['p', "Not quite. Generative engine optimisation (GEO) is the work you do to get mentioned and cited in AI answers: content, structured data, reputation and technical access. AI visibility is how you measure whether that work is paying off. One is the activity, and the other is the scoreboard."],
 ['h3s', 'How often should I track AI visibility?'],
 ['p', "Weekly or monthly is enough for most brands, as long as the prompt set stays the same. AI answers vary from run to run, so daily checks mostly show noise. Look at the trend over a month or a quarter, and check again after a major content change or a model update."],
 ['h3s', 'Does ranking on Google improve AI visibility?'],
 ['p', "Often, especially for Google's AI Overviews and AI Mode, which draw on Google's own index. For the hospital in this post, about 96 percent of the AI responses Ahrefs found came from those two features. But ranking isn't a guarantee, and ChatGPT or Perplexity may cite different sources."],
 ['cta', "Has your AI visibility score ever told you something you could act on? Or did it just give you a number for the report?", "If you try the PACE check, or if it doesn't work the way I described, write to me. I'd genuinely love to hear how it goes.", 'Get in touch &rarr;', SITE + '/contact/'],
]
json.dump(b, open(sys.argv[1], 'w'), ensure_ascii=True)
