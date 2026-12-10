"""Builds content/essays/businesses-in-chatgpt.json from the Checkpoint 2 review doc (11 Nov 2026).
Usage: python3 businesses-in-chatgpt.py <out.json>"""
import json, sys

def a(text, href):
    return '<a href="%s">%s</a>' % (href, text)

SITE = 'https://vineetonmarketing.com'
OPENAI = 'https://community.openai.com/t/introducing-businesses-in-chatgpt-in-beta/1414865'
HUB = 'https://chatgpt.com/business-hub'
REUTERS = 'https://www.thestar.com.my/tech/tech-news/2026/11/11/openai-lets-businesses-claim-chatgpt-profiles-adds-ai-agents-for-us-e-commerce-firms'

b = [
 ['p', "<strong>On 10 November 2026, OpenAI opened a door marketers have been asking for since <a href=\"https://vineetonmarketing.com/on-page-seo-ai-search/\">AI search</a> took off. Businesses in ChatGPT, now in beta, lets you claim your ChatGPT business profile, correct the details ChatGPT shows, add your products and see how often it mentions you. It won't make ChatGPT recommend you more. But it gives you control over your facts, and the first data from OpenAI itself on how you show up.</strong>"],
 ['p', "That's the short answer. Here's my launch-day read: what it is, how it compares to Google Business Profile, what it won't do, and the five things I'd do this week."],
 ['box', 'Key takeaways', 'ul', [
   "Businesses in ChatGPT is an OpenAI beta, launched on 10 November 2026, that lets verified owners claim and correct their ChatGPT business profile.",
   "Claimed profiles get a blue check and aggregated insights, including mentions, views, website clicks and the topics people discuss when ChatGPT cites your site.",
   "OpenAI says claiming a profile, or paying for ChatGPT Ads, does not change how often ChatGPT recommends a business.",
   "Business Agents, branded chats customers can open from a profile, are limited to eligible US ecommerce and online service businesses for now."]],

 ['h2', 'What is a ChatGPT business profile, in plain language?', 'what-it-is'],
 ['p', "Think of it as a front desk for your brand inside ChatGPT. (It's not the same as ChatGPT Business, OpenAI's paid plan for teams. More on that in the FAQ.)"],
 ['p', "Until now, ChatGPT built its picture of your business from whatever it found on the web: your website, directories, reviews and news. If that picture was wrong, you had no direct way to fix it."],
 ['p', "Business Hub, the dashboard behind it, changes that. If you own a business with a website, or you're authorised to represent one, you can claim its profile. OpenAI confirms the claim through a business phone number, email address, website domain or Shopify account. Once claimed, the profile shows a blue check. (" + a("OpenAI's announcement", OPENAI) + ")"],
 ['p', "From there you can update your name, category, address or service area, hours, contact details and products or services. Retailers can upload product feeds with pricing and availability, and Shopify merchants can connect their store directly."],
 ['p', "There's a second layer called Business Agents. It's a labelled chat, built on your information, that a customer can open from your profile to ask questions. For now, it's only for eligible ecommerce and online service businesses in the US."],
 ['p', "<strong>ChatGPT used to only talk about your business. Now you get to talk back.</strong>"],

 ['h2', 'Is it Google Business Profile for ChatGPT?', 'vs-google-business-profile'],
 ['p', "That's the comparison every marketer will make, and it's mostly fair."],
 ['table', ['', 'Google Business Profile', 'Businesses in ChatGPT'], [
   ['<strong>Where it appears</strong>', 'Google Search and Maps', 'ChatGPT answers and business profiles'],
   ['<strong>What you can edit</strong>', 'Name, hours, address, services, photos, posts', 'Name, category, address or service area, hours, contact, products, product feeds'],
   ['<strong>What it tells you</strong>', 'Profile views, searches, calls, website clicks', 'Mentions, views, website clicks, discovery topics'],
   ['<strong>Effect on visibility</strong>', 'A complete profile helps local results', "OpenAI says claiming doesn't guarantee higher placement"]]],
 ['cite', "Source: author's comparison, based on OpenAI's launch materials (10 November 2026)."],
 ['p', "The big difference is the last row. On Google, a well-kept profile is part of how you win local search. On ChatGPT, OpenAI is clear that recommendations stay independent."],

 ['h2', 'Does claiming your business help you rank in ChatGPT?', 'does-it-help-ranking'],
 ['p', "No. OpenAI says claiming does not guarantee higher placement or sales. Paying for ChatGPT Ads doesn't change how often ChatGPT recommends a business either, and sponsored placements are labelled separately from answers (" + a('Reuters, 10 November 2026', REUTERS) + ")."],
 ['p', "So why bother? Two reasons."],
 ['p', "First, accuracy. When ChatGPT gets your hours, prices or services wrong, you now have a place to correct them."],
 ['p', "Second, measurement. For the first time, mentions and clicks come straight from OpenAI, not from a third-party tracker running sample prompts. Here's the thing: that's the part I'm most interested in."],
 ['quote', "Claiming won't win you the recommendation. Your website, your reviews and what others say about you still do that.", ''],
 ['p', "That's why the work on your own site, like clear " + a('schema markup', SITE + '/schema-markup-ai-visibility/') + " and consistent " + a('sameAs links', SITE + '/sameas-schema/') + ", still matters more than any profile. The same habits that help you " + a("show up in Google's AI Overviews", SITE + '/rank-in-ai-overviews/') + " apply here."],

 ['h2', "What I'd do this week", 'what-to-do'],
 ['ol', [
   "<strong>Check what ChatGPT says today.</strong> Ask it about your business by name, by category and by location. Save the answers.",
   "<strong>Claim your ChatGPT business profile.</strong> Start at " + a('chatgpt.com/business-hub', HUB) + ". If you manage accounts for clients, the owner should claim it or authorise you to. OpenAI Enterprise customers and advertisers go through their OpenAI representative.",
   "<strong>Fix the facts, then match them everywhere.</strong> Your hours, address and services should read the same in ChatGPT, on your website, on your Google Business Profile, in your schema and in your llms.txt file, which my free " + a('llms.txt generator', SITE + '/ai-tools/llms-txt-generator/') + " can build.",
   "<strong>Add your products.</strong> Retailers should upload a product feed or connect Shopify, so prices and availability stay current.",
   "<strong>Set a baseline.</strong> When your first mentions and clicks appear, note them, and add ChatGPT to your monthly report next to Google."]],

 ['h2', 'Where it falls short', 'limits'],
 ['p', "It's a beta, and it shows."],
 ['ul', [
   "Insights only appear once activity passes thresholds OpenAI hasn't disclosed, so smaller businesses may see nothing for a while.",
   "The blue check means the profile is claimed, not that every detail is checked. OpenAI says profiles can include information from other sources.",
   "Not every business can claim. Eligibility depends on industry, location and verification checks.",
   "Business Agents are US-only for now. In the UAE you can claim a profile, but you can't launch an agent yet."]],
 ['p', "For healthcare brands, I'd be careful. Keep the profile to plain facts like specialities, locations and hours, and let your compliance team see it before it goes live."],
 ['tip', 'Bonus Tip: Take a "before" picture', "Before you claim anything, ask ChatGPT five questions a customer would ask, such as \"best dermatology clinic in Dubai\" or \"what are [your brand]'s opening hours?\". Screenshot the answers and date them. In three months, you'll have a real before and after, not a guess."],

 ['h2', 'Frequently asked questions', 'faq'],
 ['h3s', 'What is Businesses in ChatGPT?'],
 ['p', "Businesses in ChatGPT is an OpenAI beta, launched on 10 November 2026, that lets businesses claim a profile inside ChatGPT. Through a dashboard called Business Hub, verified owners can update their details, add products and see aggregated insights on mentions, views and website clicks. Eligible US businesses can also build a Business Agent that answers customer questions."],
 ['h3s', 'How do I claim my ChatGPT business profile?'],
 ['p', "Go to chatgpt.com/business-hub and start a claim. You need to own the business or be authorised to represent it, and the business needs a website. OpenAI confirms the claim through a business phone number, email address, website domain or Shopify account. Enterprise customers and advertisers claim through their OpenAI representative instead."],
 ['h3s', 'Does claiming my business improve my ranking in ChatGPT?'],
 ['p', "No. OpenAI says claiming a profile does not guarantee higher placement or sales, and that ChatGPT continues to make independent recommendations. Paying for ChatGPT Ads doesn't change how often it recommends a business either. Claiming helps you keep your information accurate and gives you data on how often ChatGPT mentions you."],
 ['h3s', 'Is Businesses in ChatGPT available in the UAE?'],
 ['p', "Eligible businesses can claim a profile wherever ChatGPT is available, which includes the UAE. Business Agents, the branded chats customers open from a profile, are currently limited to eligible ecommerce and online service businesses in the United States. OpenAI says it plans to expand over time but hasn't shared dates."],
 ['h3s', 'What insights does Business Hub show?'],
 ['p', "Business Hub shows aggregated insights: how often ChatGPT mentions your business, profile views, clicks to your website and discovery topics, which are common themes in conversations that cite your site. The data only appears once activity passes OpenAI's thresholds. OpenAI says it does not share users' conversations or Business Agent chats with businesses."],
 ['h3s', 'Is Businesses in ChatGPT the same as ChatGPT Business?'],
 ['p', "No. " + a('ChatGPT Business', 'https://chatgpt.com/business/') + " is OpenAI's paid plan for teams: a shared, secure workspace with admin controls for users, usage and billing. Businesses in ChatGPT is the beta for claiming and managing your business profile, which is how customers see you inside ChatGPT. One is for your team to use ChatGPT. The other is for how ChatGPT presents your business."],
 ['cta', "Have you claimed your business in ChatGPT yet, or are you waiting to see what the insights actually show?", "If you try this, or if it doesn't work the way I described, write to me. I'd genuinely love to hear how it goes.", 'Get in touch &rarr;', SITE + '/contact/'],
]
json.dump(b, open(sys.argv[1], 'w'), ensure_ascii=True)
