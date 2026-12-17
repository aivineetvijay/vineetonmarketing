"""Builds content/essays/google-business-profile-doctors-uae.json from the review doc
"Google Business Profile for UAE doctors, done right (review draft)" (17 Dec 2026).
No contents list (short post, as in the doc).
Usage: python3 google-business-profile-doctors-uae.py <out.json>"""
import json, sys

def a(text, href):
    return '<a href="%s">%s</a>' % (href, text)

SITE = 'https://vineetonmarketing.com'
GBP_GUIDELINES = 'https://support.google.com/business/answer/3038177?hl=en'
GBP_RESTRICTIONS = 'https://support.google.com/business/answer/14114287'
DHA = 'https://www.dha.gov.ae/en/circulars/details/CIR-2026-00000144'
DOH = 'https://doh.gov.ae/-/media/Feature/Resources/Circulars/26--2023.ashx'
UAE_LAW = 'https://uaelegislation.gov.ae/en/legislations/1209/download'
SER = 'https://www.seroundtable.com/google-maps-qa-feature-ask-40594.html'

b = [
 ['p', "<strong>Search a specialist\u2019s name in Dubai or Abu Dhabi, and you often see their Google Business Profile before their website. So here\u2019s the short answer. Most UAE doctors should have their own profile, separate from the clinic, at the licensed facility where they see patients. It must follow two sets of rules: Google\u2019s guidelines for individual practitioners, and your regulator\u2019s rules on medical advertising.</strong>"],
 ['p', "Here\u2019s how to set it up, what UAE advertising rules mean for it, and how to handle reviews."],
 ['box', 'Key takeaways', 'ul', [
   "Google lets doctors have their own Business Profile, separate from the clinic, but only one per doctor, not one per specialty.",
   "Your profile name is your real name, with \u201cDr.\u201d if you like, and no keywords, specialties or locations.",
   "Treat your description and posts as medical advertising. DHA\u2019s standards ban absolute claims such as \u201cthe best\u201d and \u201c100%\u201d.",
   "Ask every patient for a review the same way, offer nothing in return, and never confirm in a reply that someone was a patient."]],

 ['h2', 'Does a doctor need a separate profile from the clinic?', 'separate-profile'],
 ['p', "Usually, yes. Google\u2019s " + a('business guidelines', GBP_GUIDELINES) + " treat doctors as \u201cindividual practitioners\u201d, so you can have a profile in your own name. How it looks depends on your setup:"],
 ['table', ['Your setup', 'What Google expects'], [
   ['<strong>Several doctors at one clinic</strong>', 'The clinic has its own profile. Each doctor has a separate one, titled with the doctor\u2019s name only.'],
   ['<strong>One doctor practising under a clinic brand</strong>', 'One shared profile, named \u201c[Brand]: [Doctor name]\u201d.'],
   ['<strong>One doctor, several specialties</strong>', 'Still one profile. Google doesn\u2019t allow separate profiles for each specialty.']]],
 ['p', "Patients must be able to reach you there during your stated hours."],
 ['p', "<strong>One doctor, one profile, at the place patients can actually find you.</strong>"],

 ['h2', 'How do you set up a Google Business Profile as a doctor?', 'setup'],
 ['ol', [
   "<strong>Search first.</strong> Google may already have a listing for you. Claim it instead of creating a duplicate.",
   "<strong>Use your real name.</strong> \u201cDr.\u201d is allowed. Specialties, taglines and locations are not, and can get the profile suspended.",
   "<strong>Pick the most specific category.</strong> \u201cDermatologist\u201d, not \u201cMedical clinic\u201d. Use as few categories as possible.",
   "<strong>Use the facility\u2019s address and a direct line.</strong> Where you\u2019re licensed to practise, not a call centre number.",
   "<strong>Add hours, a booking link and real photos.</strong> No patient photos without written consent.",
   "<strong>Verify.</strong> Most new profiles need a short, continuous video showing the street, signage and proof you work there."]],

 ['h2', 'What do UAE health regulators expect from your profile?', 'uae-rules'],
 ['p', "In August 2026, the Dubai Health Authority (DHA) sent all facilities a " + a('circular on its Standards for Medical Advertisement Content on Social Media', DHA) + ". They name platforms such as Instagram, Facebook, TikTok and LinkedIn. Google Business Profile isn\u2019t on that list."],
 ['p', "But a description that promotes your services reads like advertising, so write as if the standards apply. That\u2019s a marketer\u2019s reading, not legal advice. In practice:"],
 ['ul', [
   "<strong>No absolute claims.</strong> The DHA standards ban phrases such as \u201cthe best\u201d, \u201c100%\u201d, \u201cno side effects\u201d and \u201cimmediate results\u201d.",
   "<strong>Written consent for patient content.</strong> Photos, videos or statements need documented consent, limited to the agreed purpose and period.",
   "<strong>Medical director sign-off.</strong> In Dubai, posts that name a facility need approval from its medical director.",
   "<strong>Abu Dhabi has its own process.</strong> The Department of Health Abu Dhabi (DoH) has facilities log advertising materials on its Health Media and Advertising system (" + a('circular 26/2023', DOH) + ")."]],

 ['h2', 'How should doctors handle Google reviews in the UAE?', 'reviews'],
 ['ul', [
   "<strong>Never offer anything for a review.</strong> Google treats discounts or free services for reviews as \u201cfake engagement\u201d.",
   "<strong>Don\u2019t filter who you ask.</strong> Asking only happy patients is review gating, which Google doesn\u2019t permit.",
   "<strong>Know the penalty.</strong> Under its " + a('Business Profile restrictions policy', GBP_RESTRICTIONS) + ", Google can stop new reviews, unpublish existing ones and show patients a warning on your profile."]],
 ['p', "Replies need care too. Under " + a('UAE Federal Law No. 2 of 2019', UAE_LAW) + ", providers can\u2019t disclose patient data without consent. \u201cSorry your knee surgery didn\u2019t go as planned\u201d confirms a patient and names their treatment."],
 ['code', [
   "Thank you for taking the time to share this. We'd like to understand",
   "more and look into it properly. Please contact our patient relations",
   "team on [number] so we can speak with you directly."]],
 ['cite', "Illustrative reply to a negative review. It doesn\u2019t confirm the person was a patient or mention any treatment."],

 ['h2', 'Google removed Q&A. What does that mean for doctors?', 'ask-maps'],
 ['p', "In December 2025, Google " + a('confirmed it was removing Q&amp;A', SER) + " from Business Profiles in Maps. A Gemini-powered \u201cAsk\u201d feature now answers from your profile, reviews and other sources."],
 ['p', "You can\u2019t answer questions yourself any more, and a thin profile leaves the AI guessing. So put what patients ask about, such as languages, hours and what you treat, on your profile and your website. Connect the two with " + a('sameAs schema', SITE + '/sameas-schema/') + ". My guides to " + a('schema for AI visibility', SITE + '/schema-markup-ai-visibility/') + " and " + a('ranking in AI Overviews', SITE + '/rank-in-ai-overviews/') + " go further."],
 ['callout', 'Framework', 'The CLEAR profile check', 'ol', [
   "<strong>Claimed:</strong> one verified profile per doctor, with no duplicates.",
   "<strong>Licensed location:</strong> your facility\u2019s address and direct phone.",
   "<strong>Exact name:</strong> your real name, a title if you like, and nothing else.",
   "<strong>Advertising-safe:</strong> copy that passes your regulator\u2019s ad rules.",
   "<strong>Reviews done fairly:</strong> everyone asked, nothing offered, replies that reveal nothing."]],
 ['tip', 'Bonus Tip: Search yourself like a patient', "Search your name in Google Maps while signed out. Ask your profile a patient\u2019s question, such as which languages you speak. If the answer is wrong, fix your profile or website."],

 ['h2', 'Frequently asked questions', 'faq'],
 ['h3s', 'Can a doctor have a Google Business Profile separate from their clinic?'],
 ['p', "Yes. Google treats doctors as individual practitioners, so a doctor can have their own profile alongside the clinic\u2019s, titled with their own name. A solo doctor practising under a clinic brand should share one profile instead, named \u201c[Brand]: [Doctor name]\u201d."],
 ['h3s', 'Can I use \u201cDr.\u201d in my Google Business Profile name?'],
 ['p', "Yes. Google allows a title or qualification such as \u201cDr.\u201d in a practitioner\u2019s profile name. Don\u2019t add specialties, locations, taglines or keywords. Google treats these as name stuffing, which can get the profile suspended. Keep the name the same as on your licence and signage."],
 ['h3s', 'Do DHA advertising rules apply to Google Business Profile?'],
 ['p', "DHA\u2019s Standards for Medical Advertisement Content on Social Media name platforms such as Instagram and LinkedIn, not Google Business Profile. But descriptions and posts that promote services are advertising in plain terms, so the safe approach is to follow the same rules."],
 ['h3s', 'Can I ask patients for Google reviews in the UAE?'],
 ['p', "Yes, if you ask fairly. Google lets businesses request reviews but prohibits offering anything in return, such as a discount. It also doesn\u2019t permit review gating, meaning asking only patients you think were happy. Ask every patient the same way."],
 ['h3s', 'How should a doctor reply to a negative Google review?'],
 ['p', "Briefly and politely, without confirming the reviewer was your patient. UAE Federal Law No. 2 of 2019 restricts providers from disclosing patient data without consent. Don\u2019t mention a diagnosis, treatment or visit. Invite them to contact your patient relations team directly."],
 ['cta', "Have you checked what Google shows when a patient searches your name?", "If you try this, or if it doesn\u2019t work the way I described, write to me. I\u2019d genuinely love to hear how it goes.", 'Get in touch &rarr;', SITE + '/contact/'],
]
json.dump(b, open(sys.argv[1], 'w'), ensure_ascii=True)
