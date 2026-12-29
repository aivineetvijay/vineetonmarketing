"""Builds content/essays/viral-hooks-of-2026.json from the review doc
"20 hooks that blew up in 2026: review draft" (29 Dec 2026).
Primary keyword (from Vineet): "viral hooks of 2026". It is worked into the lead and FAQ 02;
the 20 hooks are h3 subheadings.
Usage: python3 viral-hooks-of-2026.py <out.json>"""
import json, sys

def a(text, href):
    return '<a href="%s">%s</a>' % (href, text)

SITE = 'https://vineetonmarketing.com'
VIRALAPP = 'https://viral.app/blog/insights/tiktok-hooks-vs-instagram-hooks'

# One real YouTube example per hook (checked live via YouTube oEmbed on 29 Dec 2026; titles as published).
# Hook 11 has none on purpose: the examples found made income claims the post can't vouch for.
# Hook 4's example is a close variant ("If you own a watch, stop doing this").
VIDEOS = {
    1: ('hADSIeb7-8U', 'Stop Scrolling If You Use A Mac: 4 Claude Code Tricks', 'Jonathan Acu\u00f1a'),
    2: ('tUHhCNsr2l4', 'If You\u2019re Always the Planner, Watch This', 'The Financial Diet'),
    3: ('C0vuwyYS4zQ', 'This is Your Sign! Plan the Perfect Arcade Date at Fun City', 'Fun City India'),
    4: ('Vbrw7ktmQ_w', 'If You Own a Watch, Stop Doing This', 'Secondhand Rich'),
    5: ('z5sGKgh_XTc', 'Nobody Is Talking About These 2027 Movies', 'Frame Rate'),
    6: ('l7UU-hWgGgg', 'Wait For It\u2026 Most Satisfying Kindness', 'Dulcet Motives'),
    7: ('Db2tBDuAi2s', 'Watch this BEFORE You Buy a Car!', 'Chris D. Roberts'),
    8: ('baX1V2Pj4tY', 'Car Battery Installation: You\u2019re Doing It WRONG!', 'Simple Auto Tips'),
    9: ('w3fHIE-VbmU', 'Day 1 of Trying to Pay Off $6,000 in Debt Using YouTube', 'debttozero'),
    10: ('2nUfcKSfat4', 'I Quit My Job & Went All In On My Dreams. Here\u2019s What Happened', 'Seve, Sunny Kind Journey'),
    12: ('JrlaBwuJhjM', 'How It Started vs. How It\u2019s Going', 'Scentsy'),
    13: ('rAV2XUNiHCw', 'Unpopular Opinion, Hear Me Out!', 'Miya Moore'),
    14: ('2-AQVKGr6ZQ', 'Am I the only one who does this?!', 'JennKindaExists'),
    15: ('e287NshpzeQ', 'Get ready with me while I tell you things you might not know about me', 'Rebecca-Louise'),
    16: ('uJ5Az-2Cyjo', 'A Day in My Life as a Cabin Crew Mom', 'FlywithTasleem'),
    17: ('OEU_egoq2sg', '5 Things I Wish I Knew Before Starting A Business', 'Kelvin McNeil'),
    18: ('qFICfGD9A00', 'I tried YouTube Premium Lite\u2026 (So You Don\u2019t Have To)', 'Cameron Dougherty Tech'),
    19: ('Akq27QOGdY0', '5 Things I Would Never Do As A Dentist', 'Concierge Dentistry'),
    20: ('zuMlA5mLODg', '3 mistakes you\u2019re making with uncountable nouns', 'BBC Learning English'),
}

def hook(n, line, why, example):
    """One table row: hook, why it works, a line to try, a real example. Consecutive rows are merged into one table per hook type."""
    watch = '\u2014'
    if n in VIDEOS:
        vid, title, channel = VIDEOS[n]
        watch = '<a href="https://www.youtube.com/watch?v=%s" target="_blank" rel="noopener">%s</a> (%s)' % (vid, title.replace('&', '&amp;'), channel)
    return [['_row', ['<strong>%d. %s</strong>' % (n, line), why, example, watch]]]

toc = [
    ['What is a social media hook?', 'what-is-a-hook'],
    ['Hooks that speak straight to you', 'direct-hooks'],
    ['Hooks that make you curious', 'curiosity-hooks'],
    ['Hooks that start a story', 'story-hooks'],
    ['Hooks that sound like a friend', 'friendly-hooks'],
    ['Hooks that share experience', 'expert-hooks'],
    ['Do these familiar hooks still work?', 'still-work'],
    ['The Borrow Test', 'borrow-test'],
    ['FAQ', 'faq'],
]

b = [
 ['p', "<strong>My first list for this post was built on view counts. One hook on it, \u201cHair color hack\u201d, had 38.2 million views on Instagram, and I couldn\u2019t remember ever seeing it. So I threw that list away. The viral hooks of 2026 are the ones you can finish in your head: \u201cHear me out\u201d, \u201cThis is your sign to...\u201d, \u201cDay 1 of...\u201d. Here are 20 of them, why each one works, and how to make it yours.</strong>"],
 ['p', "Most of these lines weren\u2019t born in 2026. They\u2019re the ones that kept turning up all year. So how do you use a line everyone knows without sounding like everyone else? That\u2019s what the examples are for."],
 ['p', "Each table below covers four hooks: why each one works, a line you can adapt, and, for most, a real video that opens with it."],
 ['box', 'Key takeaways', 'ul', [
   "A big view count doesn\u2019t mean people remember the hook. Familiar lines stay because thousands of creators repeat them.",
   "The 20 hooks fall into five types: direct, curious, story, friendly and expert.",
   "Reels with captions that opened as a numbered list broke out 7.4% of the time, against 4.9% for all Reels, in viral.app\u2019s data.",
   "A familiar hook only works if the next few words are specific to you.",
   "Before you post, check four things: promise, proof, fit and swap."]],
 ['toc', 'In this article', toc],

 ['h2', 'What is a social media hook?', 'what-is-a-hook'],
 ['p', "A social media hook is the first thing people see or hear in your post. It can be the first line of a caption, the cover of a carousel, or the opening words of a video."],
 ['p', "Think of a shop window. It doesn\u2019t sell the shirt. It gets you through the door."],
 ['p', "<strong>A good hook doesn\u2019t sell. It buys you the next few seconds.</strong>"],

 ['h2', 'Hooks that speak straight to you', 'direct-hooks'],
 ['p', "These hooks pick one person out of the crowd. If it\u2019s you, you stop."],
] + hook(1, "\u201cStop scrolling if you...\u201d", "It catches you doing the exact thing it mentions. The words after \u201cif you\u201d do the real work.", "\u201cStop scrolling if you\u2019ve had the same website since 2019.\u201d") \
  + hook(2, "\u201cIf you\u2019re a [person], watch this\u201d", "It tells everyone else they can leave. That\u2019s a good thing.", "\u201cIf you\u2019re a first-time landlord, watch this.\u201d") \
  + hook(3, "\u201cThis is your sign to...\u201d", "It gives people permission to do something they already wanted to do.", "\u201cThis is your sign to book the Friday off.\u201d") \
  + hook(4, "\u201cStop doing this if you want...\u201d", "It points to a mistake and a reward in one line. Show the mistake quickly, or people feel tricked.", "\u201cStop doing this if you want your plants to survive summer.\u201d") + [

 ['h2', 'Hooks that make you curious', 'curiosity-hooks'],
 ['p', "These hooks hide something small. You stay to find out what it is."],
] + hook(5, "\u201cNobody is talking about this\u201d", "It promises news before your friends hear it. It\u2019s also one of the most worn-out lines online, so use it only when the news is real.", "\u201cNobody is talking about the new parking rule on our street.\u201d") \
  + hook(6, "\u201cWait for it...\u201d", "Three words that ask for patience. The ending has to be worth it.", "\u201cWait for it...\u201d over a cake that\u2019s about to be cut.") \
  + hook(7, "\u201cWatch this before you buy...\u201d", "It reaches people at the moment they\u2019re about to spend money.", "\u201cWatch this before you buy a second-hand car.\u201d") \
  + hook(8, "\u201cYou\u2019re doing it wrong\u201d", "It stings a little, so you check. Pick a small, everyday task and stay kind.", "\u201cYou\u2019re storing your coffee wrong.\u201d") + [
 ['p', "<strong>Curiosity gets the click. The answer earns the follow.</strong>"],

 ['h2', 'Hooks that start a story', 'story-hooks'],
 ['p', "These hooks drop you into the middle of something, and you want to know how it ends."],
] + hook(9, "\u201cDay 1 of trying to...\u201d", "It\u2019s a promise that there will be a Day 2. People follow to see if you make it.", "\u201cDay 1 of trying to fill our caf\u00e9 on a Monday.\u201d") \
  + hook(10, "\u201cI quit my job. Here\u2019s what happened\u201d", "A big decision, told plainly. It works for smaller decisions too.", "\u201cWe stopped offering discounts. Here\u2019s what happened.\u201d") \
  + hook(11, "\u201cHow I went from [this] to [that]\u201d", "You see the start and the finish, so you want the middle. Use only results you can show.", "\u201cHow I went from hating mornings to running at 6.\u201d") \
  + hook(12, "\u201cHow it started / how it\u2019s going\u201d", "Two pictures and the whole story is told. It\u2019s perfect for anniversaries and makeovers.", "\u201cHow it started: one table. How it\u2019s going: a queue outside.\u201d") + [

 ['h2', 'Hooks that sound like a friend', 'friendly-hooks'],
 ['p', "These hooks feel like a message from someone you know, not a brand."],
] + hook(13, "\u201cHear me out...\u201d", "It admits the idea is a bit odd. That honesty makes you listen.", "\u201cHear me out: breakfast for dinner, every Thursday.\u201d") \
  + hook(14, "\u201cAm I the only one who...\u201d", "It\u2019s a question people love to answer with \u201cno, me too\u201d. Great for comments.", "\u201cAm I the only one who reads the reviews before the menu?\u201d") \
  + hook(15, "\u201cGet ready with me while I...\u201d", "The getting ready is just the background. The story is the reason to stay.", "\u201cGet ready with me while I tell you about our worst launch.\u201d") \
  + hook(16, "\u201cA day in my life as a...\u201d", "People are curious about other people\u2019s jobs, even the ordinary ones.", "\u201cA day in my life as a school bus driver.\u201d") + [

 ['h2', 'Hooks that share experience', 'expert-hooks'],
 ['p', "These hooks say, \u201cI\u2019ve done this, so let me save you the trouble.\u201d Use them only if you have."],
] + hook(17, "\u201cThings I wish I knew before...\u201d", "It turns your mistakes into someone else\u2019s shortcut.", "\u201cThings I wish I knew before renovating a kitchen.\u201d") \
  + hook(18, "\u201cI tried it so you don\u2019t have to\u201d", "You spend the time or money, and the viewer gets the answer for free.", "\u201cI tried five meeting apps so you don\u2019t have to.\u201d") \
  + hook(19, "\u201cAs a [job], I would never...\u201d", "It gives you insider advice in one sentence. The job title is the proof.", "\u201cAs a wedding photographer, I would never book a noon ceremony.\u201d") \
  + hook(20, "\u201c3 mistakes you\u2019re making with...\u201d", "The number tells you it\u2019ll be quick, and you want to check you\u2019re not making them.", "\u201c3 mistakes you\u2019re making with your shop window.\u201d") + [
 ['p', "<strong>People don\u2019t follow experts. They follow experts who admit their mistakes.</strong>"],

 ['h2', 'Do these familiar hooks still work?', 'still-work'],
 ['p', "Yes, but the opening alone won\u2019t save a weak post. The tracking company viral.app " + a('studied how captions open', VIRALAPP) + " on videos posted between October 2025 and August 2026. It counted a \u201cbreakout\u201d as a video with at least 10 times the account\u2019s usual views."],
 ['table', ['How the caption opens', 'Instagram Reels that broke out', 'TikToks that broke out'], [
   ['All videos', '4.9%', '5.4%'],
   ['Numbered list', '7.4%', '5.2%'],
   ['\u201cHow I...\u201d or \u201cHow to...\u201d', '4.2%', '6.0%'],
   ['\u201cStop...\u201d, \u201cDon\u2019t...\u201d or \u201cWait...\u201d', '4.2%', '5.0%']]],
 ['cite', "Source: viral.app, updated October 2026."],
 ['p', "Two things stand out for me. Numbered lists did well on Reels. And \u201cStop...\u201d openings did slightly worse than average on both apps, perhaps because we\u2019ve all heard them too often."],
 ['p', "Read this as a hint, not a rule. It looks at captions, not spoken lines, and it can\u2019t prove that the opening caused the views."],
 ['p', "If you\u2019re putting money behind a post, the hook is only one part of the job. I\u2019ve covered the rest in " + a('how to run paid social ads', SITE + '/run-social-media-ads/') + ". If Snapchat is on your list, check that " + a('Snapchat advertising suits your brand', SITE + '/snapchat-advertising-uae/') + " first."],
 ['quote', "The hook can be borrowed. The next five words have to be yours.", ''],

 ['h2', 'How to make a borrowed hook your own', 'borrow-test'],
 ['callout', 'Framework', 'The Borrow Test', 'ol', [
   "<strong>Promise:</strong> can a stranger tell what they\u2019ll get?",
   "<strong>Proof:</strong> does the post really deliver it?",
   "<strong>Fit:</strong> would your customer say this, or at least smile at it?",
   "<strong>Swap:</strong> if a competitor put their logo on it, would it still work? If yes, add a detail only you have."]],
 ['p', "Ask these four questions before you use any hook. So you want yes, yes, yes and no. If you get stuck on the third question, start with " + a('who your target audience really is', SITE + '/target-audience/') + "."],
 ['tip', 'Bonus Tip: use the memory test', "Write down the hooks you remember from this week, without opening your phone. Those few lines are your best swipe file, because they\u2019ve already worked on you. Then ask why you remembered them."],

 ['h2', 'Frequently asked questions', 'faq'],
 ['h3s', 'What is a hook in social media?'],
 ['p', "A social media hook is the first thing people see or hear in your post. It could be the first line of a caption, the cover of a carousel, or the opening words of a video. Its job is to give someone a reason to stop and keep going. It doesn\u2019t need to sell anything yet."],
 ['h3s', 'What were the viral hooks of 2026?'],
 ['p', "The hooks you\u2019d recognise most from 2026 include \u201cThis is your sign to...\u201d, \u201cHear me out\u201d, \u201cThings I wish I knew before...\u201d, \u201cDay 1 of...\u201d and \u201cNobody is talking about this\u201d. Most of them are older than 2026. They stayed popular because they\u2019re easy to understand and easy to fill in with your own topic."],
 ['h3s', 'Do overused hooks still work?'],
 ['p', "They can, but a familiar opening won\u2019t carry a weak post. Because people have seen these lines so often, the words that come after the hook matter more. Add a detail only you would know, such as a price, a place or a mistake. If your line could belong to anyone, rewrite it."],
 ['h3s', 'How long should a social media hook be?'],
 ['p', "Keep it short enough to understand in about three seconds. For most posts, that means one line of roughly 12 words or fewer. Put the topic near the start, because people may only read the first few words. Then read it aloud. If you run out of breath, cut it."],
 ['h3s', 'Can I use the same hook on every platform?'],
 ['p', "Yes, but adjust how it appears. In a Reel or TikTok, say the hook and show it on screen. In a carousel, make it the cover. On LinkedIn, make it the first line, above the \u201csee more\u201d cut. The idea can stay the same while the wording fits the platform."],
 ['cta', "Which hook made you stop scrolling this year?", "Pick one from this list, add your own five words, and try it this week. If it works, or if it flops completely, write to me. I\u2019d genuinely love to hear how it goes.", 'Get in touch &rarr;', SITE + '/contact/'],
]
HEAD = ['Hook', 'Why it works', 'Try it', 'Example video']
merged = []
for blk in b:
    if blk[0] == '_row':
        if merged and merged[-1][0] == 'table' and merged[-1][1] is HEAD:
            merged[-1][2].append(blk[1])
        else:
            merged.append(['table', HEAD, [blk[1]]])
    else:
        merged.append(blk)
b = merged
json.dump(b, open(sys.argv[1], 'w'), ensure_ascii=True)
