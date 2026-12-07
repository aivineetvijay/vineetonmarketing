"""Builds content/essays/target-audience.json from the review doc "Stop defining audiences by age and gender" (7 Dec 2026).
No contents list (the doc leaves it out to keep the post short).
Usage: python3 target-audience.py <out.json>"""
import json, sys

def a(text, href):
    return '<a href="%s">%s</a>' % (href, text)

SITE = 'https://vineetonmarketing.com'
SHOPIFY = 'https://www.shopify.com/ae/blog/target-audience'
GOOGLE_HEALTH = 'https://support.google.com/adspolicy/answer/16701855'
META_2022 = 'https://developers.facebook.com/blog/post/2021/12/08/updating-metas-detailed-targeting-options/'
SMT_2024 = 'https://www.socialmediatoday.com/news/metas-removing-more-detailed-targeting-options-for-ad-campaigns/704375/'

b = [
 ['p', "<strong>At a multi-specialty hospital in the UAE, I once had two briefs on my desk: plastic surgery and endocrinology. On paper, both audiences were simply \"adults in the UAE\". In practice, they were completely different people. A target audience is the specific group of people most likely to need what you offer and act on it. In digital marketing, define it as a decision, not a demographic: who makes it, what triggers it, what they ask and where they ask it.</strong>"],
 ['p', "That's the short answer. Here's the story behind it: how I worked it out from the hospital's own patient data, the five questions I now use for every audience, and why the same method gave me two very different answers."],
 ['box', 'Key takeaways', 'ul', [
   "A target audience is the specific group of people most likely to need and act on what you offer. A target market is the wider pool they sit inside.",
   "Age, gender and location describe who someone is. They don't tell you why or when that person will act, and that's what your ads and content need to answer.",
   "In healthcare, Google and Meta restrict targeting by health condition, so you reach people through their searches, their context and your own consented data.",
   "The Five-Question Audience Brief asks who decides, what triggers it, what they ask, where they ask it and what stops them.",
   "Start from your own customer or patient data, not assumptions. It's the quickest way to see who actually converts."]],

 ['h2', 'What is a target audience?', 'what-is-target-audience'],
 ['p', "A target audience is the specific group of people your marketing is meant to reach, because they're the most likely to need what you offer and act on it."],
 ['p', "If you were looking for the target audience meaning in one line, that's it. The harder part is defining yours well."],
 ['p', "A target market is the bigger picture. It's everyone who could buy from you. Your target audience is the slice of that market that a particular campaign, ad or article is speaking to. Target marketing is simply the practice of choosing those audiences and shaping your message, channels and budget for each one."],
 ['p', "So a hospital's target market might be everyone in the UAE who needs specialist care. But the audience for a plastic surgery campaign and the audience for a diabetes clinic are two very different groups. Same hospital, same market, two audiences."],
 ['p', "Most guides stop here and tell you to list age, gender, location, income and interests. " + a("Shopify's guide", SHOPIFY) + " is a good example. That's a fine start, but it's where I think most audience definitions go wrong."],

 ['h2', "Why age and gender aren't enough", 'beyond-demographics'],
 ['p', "Demographics describe a person. They don't describe a decision."],
 ['p', "Two people can be the same age, live in the same building and earn the same salary. One is researching a procedure she has wanted for two years. The other has just come back from a check-up with a worrying blood test. Their age band is identical. Their reasons, their urgency and their questions are not. (This is an illustrative example.)"],
 ['p', "There's a practical reason too. In healthcare, you often can't target the trait that matters. Google's " + a('Health in personalised advertising policy', GOOGLE_HEALTH) + " treats health as a sensitive category, and its examples include chronic conditions like diabetes and invasive procedures like cosmetic surgery. Meta " + a('removed detailed targeting options linked to health causes', META_2022) + " in January 2022, and " + a('removed or consolidated more sensitive options', SMT_2024) + " from January 2024."],
 ['p', "So \"people with diabetes\" isn't an audience you can pick in an ad platform. Audience targeting in healthcare has to work with what you can reach: what people search for, what they read, where they are and the people who already trust you."],
 ['p', "To be fair to demographics, they still matter. They tell you the language to write in, the budget to expect and which channels to use. They're a layer of the definition, not the whole thing."],
 ['p', "<strong>If you can't target the trait, define the audience by the moment.</strong>"],

 ['h2', 'How to identify your target audience: the Five-Question Audience Brief', 'audience-brief'],
 ['p', "Here's the framework I now use for every audience. It works for any business, but I built it in healthcare, where getting it wrong wastes the most money."],
 ['callout', 'Framework', 'The Five-Question Audience Brief', 'ol', [
   "<strong>Who decides?</strong> The person who uses the service isn't always the one who books it, pays for it or approves it.",
   "<strong>What triggers it?</strong> The event that turns \"someday\" into \"now\": a test result, a wedding, a referral, a price change.",
   "<strong>What do they ask?</strong> The exact words they type or say, in their language. These become your keywords, headlines and FAQs.",
   "<strong>Where do they ask it?</strong> Google, Instagram, WhatsApp, a friend, another doctor. This decides your channel mix.",
   "<strong>What stops them?</strong> Price, trust, fear, insurance, distance. This decides your landing page and your follow-up."]],
 ['p', "Before I answer any of these, I go to the data. At the hospital, I pulled the past patient database and looked at five things: age group, gender, nationality, the services patients preferred and how they first got in touch with us."],
 ['p', "Nationality matters more in the UAE than almost anywhere. Most residents are expats, and a British patient, an Emirati patient and an Indian patient often search, compare and book in different ways."],
 ['p', "That's where demographics belong: as evidence you collect, not a guess you start with."],

 ['h2', 'Plastic surgery vs endocrinology: one brief, two audiences', 'plastic-surgery-vs-endocrinology'],
 ['p', "When I ran both specialities through the same questions, the answers barely overlapped."],
 ['table', ['Question', 'Plastic surgery', 'Endocrinology (diabetes)', 'What it shapes in the plan'], [
   ['<strong>Who decides?</strong>', 'The patient, for themselves', 'The patient, mostly men over 40', 'Who the ad and landing page speak to'],
   ['<strong>What triggers it?</strong>', 'A personal choice, planned over weeks or months', 'A diagnosis, then the need for regular follow-ups', 'The timing and urgency of the message'],
   ['<strong>What do they ask?</strong>', 'The procedure, the surgeon, the cost, the recovery', 'Where to find a diabetes doctor or endocrinologist nearby', 'Keywords, ad copy and FAQs'],
   ['<strong>Where do they ask it?</strong>', 'Instagram to explore, Google to compare, WhatsApp to enquire', 'Google Search, or they simply walk in', 'Channel mix and budget split'],
   ['<strong>What stops them?</strong>', 'Trust in the surgeon, and price', 'Self-motivation: they book, then miss the appointment', 'Landing page proof, follow-up and reminders']]],
 ['cite', "Source: author's framework, applied to a UAE hospital's patient data."],
 ['p', "Put simply, plastic surgery was a considered personal choice, researched visually and closed in conversation. Endocrinology was the opposite problem. Patients booked easily, through Google or by walking in. Then many of them didn't turn up."],
 ['p', "Here's the twist. The diabetes data did have a clear demographic: mostly men over 40, many of them not yet ready to change their lifestyle. But knowing that didn't fix anything. Knowing that they booked and then skipped the appointment did."],
 ['p', "Diabetes care depends on regular, timely check-ins with a doctor. So for this audience, the marketing job didn't end at the booking. It had to keep going until the patient walked through the door, and then bring them back."],
 ['p', "<strong>The demographic told me who. The decision told me what to fix.</strong>"],
 ['p', "Same hospital. Same city. Two completely different plans."],
 ['p', "One note for UAE marketers: health authorities restrict medical claims and the use of patient images in ads. For plastic surgery, that means building trust through the doctor's credentials and a clear process, not before-and-after promises. Check the latest DHA or DOH rules before you launch."],
 ['quote', "Demographics tell you who someone is. A good audience brief tells you why they'll act today.", ''],

 ['h2', "How to reach your target audience once it's defined", 'reach-target-audience'],
 ['p', "Once the brief is done, reaching your target audience is mostly about matching each answer to a channel."],
 ['ol', [
   "<strong>Turn \"what they ask\" into search.</strong> Use the exact phrases as keywords, ad headlines and FAQ questions. In healthcare, Search is where intent is easiest to see.",
   "<strong>Let creative do the targeting on social.</strong> With interest targeting limited, speak to the trigger in your first line so the right person stops scrolling. I wrote more about this in " + a('how to run paid social ads', SITE + '/run-social-media-ads/') + ".",
   "<strong>Use your own data, carefully.</strong> Outside healthcare, consented customer lists and website audiences are your best signal. In healthcare, check Google's personalised ads policy first, because remarketing and customer lists are restricted for health content.",
   "<strong>Fix the path from click to booking.</strong> Your landing page should answer \"what stops them\" before they ask. Here's " + a("how I built a doctor's plan from zero", SITE + '/digital-marketing-for-doctors/') + ".",
   "<strong>Tag every channel.</strong> Consistent UTMs show which audience actually booked. The free " + a('healthcare UTM builder', SITE + '/ai-tools/utm-builder/healthcare/') + " on my site does this in a minute."]],

 ['h2', 'Where this breaks', 'limits'],
 ['p', "No framework is perfect, and this one has three honest limits."],
 ['ul', [
   "<strong>No data yet.</strong> A new clinic or brand has no customer database. Answer the five questions from interviews with the team, then replace the guesses with real data as it comes in.",
   "<strong>Your data shows who came, not who didn't.</strong> A database tells you who already converts. Look at search queries and competitor audiences to spot the people you're missing.",
   "<strong>Audiences move.</strong> A new service, a price change or a platform policy update can shift the answers. Review the brief whenever one of those happens."]],
 ['tip', 'Bonus Tip: talk to the front desk', "The people answering the phone hear the real questions every day. Spend 20 minutes with them and write down the exact words customers use. Those words make better keywords and headlines than any persona workshop."],

 ['h2', 'Frequently asked questions', 'faq'],
 ['h3s', 'What is a target audience in digital marketing?'],
 ['p', "A target audience is the specific group of people a campaign is built to reach, because they're the most likely to need your offer and act on it. In digital marketing, define it by the decision they're making: who decides, what triggers it, what they search and where. Demographics such as age and location are one layer of that definition, not the whole of it."],
 ['h3s', 'What is the difference between a target market and a target audience?'],
 ['p', "A target market is everyone who could buy from you, such as all adults in the UAE who need specialist care. A target audience is the narrower group a specific campaign speaks to, such as people researching a cosmetic procedure. One business usually has one target market and several target audiences, each with its own message and channels."],
 ['h3s', 'How do you identify your target audience?'],
 ['p', "Start with your own customer data: who buys, their age group, gender, nationality, which services they choose and how they first contacted you. Then answer five questions: who decides, what triggers it, what they ask, where they ask it and what stops them. Check the answers against search data and conversations with the people who speak to customers every day."],
 ['h3s', 'How do you find your target audience on social media?'],
 ['p', "Start with where your audience already asks questions, not with interest lists. Look at which platforms your existing customers came from, then write creative that speaks to their trigger in the first line. Broad targeting with clear creative often finds the right people better than narrow interests, especially where platforms restrict sensitive targeting such as health."],
 ['h3s', 'Can you target patients by health condition in Google or Meta ads?'],
 ['p', "No. Google treats health as a sensitive category in personalised advertising, including chronic conditions like diabetes and cosmetic surgery. Meta removed health-related detailed targeting options in 2022 and 2024. Healthcare marketers reach patients through search intent, contextual content, location and carefully reviewed first-party data instead, always within local health advertising rules."],
 ['cta', "Have you ever had two audiences that looked identical on paper but behaved completely differently?", "If you try the five questions on your own audiences, or if they don't work the way I described, write to me. I'd genuinely love to hear how it goes.", 'Get in touch &rarr;', SITE + '/contact/'],
]
json.dump(b, open(sys.argv[1], 'w'), ensure_ascii=True)
