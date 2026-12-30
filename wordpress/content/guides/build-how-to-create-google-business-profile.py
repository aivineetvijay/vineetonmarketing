"""Builds content/guides/how-to-create-google-business-profile.json from the approved Claude doc
"How to get your business on Google Search and Maps with a Google Business Profile" (30 Dec 2026), with an intro and
FAQ added for the primary keyword "how to create Google Business Profile".
Usage: python3 build-how-to-create-google-business-profile.py <out.json>. Block types are rendered by wordpress/build/pages/guides.php."""
import json, sys

def a(text, href):
    return '<a href="%s">%s</a>' % (href, text)

def b_(s):
    return '<strong>%s</strong>' % s

def c_(s):
    return '<code>%s</code>' % s

SEMRUSH = 'https://www.semrush.com/blog/google-my-business/'
VERIFY = 'https://support.google.com/business/answer/7107242?hl=en'
GUIDE = 'https://support.google.com/business/answer/3038177?hl=en'
ADD = 'https://support.google.com/business/answer/2911778?hl=en'
VIDEO = 'https://support.google.com/business/answer/14271705?hl=en'
DESC = 'https://support.google.com/business/answer/7032839?hl=en'
SERV = 'https://support.google.com/business/answer/9455399?hl=en'
PHOTO = 'https://support.google.com/business/answer/6103862?rd=1'
QR = 'https://support.google.com/business/answer/16816815'
BOOK = 'https://support.google.com/business/answer/6218037'
CHAT = 'https://support.google.com/business/answer/15013580'
REV = 'https://support.google.com/business/answer/7035772'
USERS = 'https://support.google.com/business/answer/3403100?hl=en'
MAPS = 'https://www.google.com/maps'
BL = 'https://www.brightlocal.com/learn/google-business-profile-qa'
KT = 'https://www.khaleejtimes.com/dubai-health-authority-claims-words-cannot-be-used-in-doctor-clinic-social-media-ads'
MOHAP = 'https://mohap.gov.ae/Handlers/DownloadPDF.ashx?id=30188'
SEOCOM = 'https://www.seo.com/blog/how-to-create-google-business-profile/'
COURSERA = 'https://www.coursera.org/articles/tutorial-google-business-profile'

DESCRIPTION = ("Dr. Layla Sample is a DHA-licensed specialist dermatologist seeing adults and children at Sample Skin Clinic "
 "in Jumeirah, Dubai. She assesses and treats acne, eczema, psoriasis, rosacea, hair loss and changes in moles. "
 "A first visit covers your medical history, a skin examination and a discussion of treatment options, including "
 "their risks. Consultations are available in English and Arabic. The clinic is on the first floor, with lift "
 "access and visitor parking. Appointments can be booked online or by phone.")

b = [
 ['intro', "How to create Google Business Profile, step by step: choose the right profile, create it, verify it and fill it in, so your business shows up on Google Search and Maps. It's written for beginners and for businesses customers visit in person. The worked example is a doctor in Dubai, and the steps are the same anywhere."],

 ['part', '', 'At a glance', 'at-a-glance'],
 ['p', "Your business has a verified profile you control on Google Search and Maps, with the right category, contact details, photos and a link for collecting reviews. Creating it is free."],
 ['figure', 'gbp-setup-phases'],
 ['p', "Creating a Google Business Profile takes four phases, done in order. Each one ends with a checkpoint, so you know it worked before you move on."],

 ['part', '', 'Before you start', 'before-you-start'],
 ['kit', [
   ['Access', "A Google Account the business owns. Use a company email address, not a staff member's or an agency's personal Gmail."],
   ['Have ready', "Business name exactly as it appears on your signage, full address, local phone number, website URL and opening hours."],
   ['For verification', "A smartphone, access to the premises, and proof that you run the business, such as a licence or registration document."],
   ['For the profile', "A logo, a cover photo, photos of the exterior, interior and team, and a list of services."],
   ['Time', "About 15 minutes to enter the details (" + a('Semrush', SEMRUSH) + "), then up to 5 business days for Google's verification review (" + a('Google', VERIFY) + ")."],
 ]],

 ['part', '', 'Individual or business: how to approach your profile', 'individual-or-business'],
 ['p', "A " + b_('business profile') + " represents the place: the clinic, shop or office, under the name on its signage. An " + b_('individual profile') + " represents one public-facing professional with their own clients, such as a doctor, dentist, lawyer or real estate agent. Many businesses need both: one for the organisation, and one for each practitioner customers ask for by name (" + a('Google', GUIDE) + ")."],
 ['trouble', ['Decision', 'Business profile', 'Individual profile'], [
   ["Who qualifies", "A business with premises customers visit, or one that serves customers in an area", "A public-facing professional with their own clients. Not support staff"],
   ["Name", "Exactly as on the signage", "The person's name, with a title such as Dr. if they use one"],
   ["Category", "What the business is, such as " + c_('Skin care clinic'), "What the person is, such as " + c_('Dermatologist')],
   ["Hours", "When the premises are open", "When that person sees clients there"],
   ["Website", "The homepage", "The person's own bio page"],
   ["Services", "Everything the business offers", "Only what that person offers"],
   ["Reviews", "About the business as a whole", "About that person's work"],
   ["Owner", "The business's own Google Account", "Agreed in writing before you create it"],
 ]],
 ['sub', 'How to approach each'],
 ['list', [
   b_('Business:') + " create one profile per location first. It's the one people find when they search for the service or the brand.",
   b_('Individual:') + " then add a profile for each practitioner customers search for by name. Each one is separate from the business profile, at the same address.",
   b_('Only practitioner at a branded location:') + " don't create two profiles. Create one shared profile named " + c_('Brand: Practitioner name') + ".",
   b_('Leave out:') + " staff who don't serve clients directly, and extra profiles for each specialty. Google allows neither.",
 ]],
 ['rec', 'Recommended', "Agree who owns each individual profile before you create it. If the business owns it, the business keeps control. A professional who expects to move may want to own it, with the business added as a manager."],

 ['part', '1', 'Choose the right profile and check for duplicates', 'part-1'],
 ['step', '1.1', 'Pick your profile type', [
   ['p', "Match your situation to one row. The rules come from Google's " + a('guidelines for representing your business', GUIDE) + "."],
   ['table', ['Your situation', 'Recommended setup', 'Address'], [
     ["Customers visit you", "One profile per location", "Show it"],
     ["You only travel to customers", "One service-area profile", "Hide it"],
     ["Both", "One profile with an address and a service area", "Show it"],
     ["Doctor, lawyer or similar, one of several at a location", "Your own profile, separate from the organisation's", "Show it"],
     ["The only practitioner at a branded location", "One shared profile named " + c_('Brand: Practitioner name'), "Show it"],
     ["Online only, no in-person contact", "Not eligible. Stop here", "None"],
   ]],
   ['rec', 'Do this, not that', "Use your real premises, not a virtual office or P.O. box. Google accepts neither."]]],
 ['step', '1.2', 'Search for an existing profile', [
   ['p', "Open " + a('Google Maps', MAPS) + " on a computer and search for your business name and city. For a practitioner, search the person's name as well."]]],
 ['step', '1.3', 'Follow the matching route', [
   ['table', ['What you find', 'What to do'], [
     ["No profile", "Go to Phase 2"],
     ["A profile with " + b_('Claim this business'), "Click it, click " + b_('Manage now') + ", then go to Phase 3"],
     ["A verified profile someone else manages", "Click " + b_('Request access') + " in the claim flow and submit the form. " + a('Semrush', SEMRUSH) + " puts the owner's response window at 3 days"],
   ]],
   ['rec', 'Do this, not that', "Claim the existing profile, don't create a second one. Google allows one profile per business at each location."],
   ['check', "You know which profile type you need, and you have confirmed that no profile exists or started claiming the one that does."]]],

 ['part', '2', 'Create your Google Business Profile', 'part-2'],
 ['p', "Google changes the order of these screens by country and business type. Some accounts ask for " + b_('Online retail') + ", " + b_('Local store') + " or " + b_('Service business') + " first. The information you enter is the same."],
 ['step', '2.1', 'Open the setup page', [
   ['p', "Sign in to the business's Google Account, then go to " + c_('business.google.com/add') + " (" + a('Google', ADD) + ")."]]],
 ['step', '2.2', 'Start a new profile', [
   ['p', "Click " + b_('Add your business to Google') + "."]]],
 ['step', '2.3', 'Enter your business name', [
   ['p', "Type the name exactly as it appears on your signage. If it isn't in the drop-down, select " + b_('Create a business with this name') + "."],
   ['rec', 'Do this, not that', "Enter " + c_('Harbour Dental') + ", not " + c_('Harbour Dental | Best Dentist in Town') + ". Google bans taglines, services and locations added to the name, and extra information can lead to suspension."]]],
 ['step', '2.4', 'Choose your primary category', [
   ['p', "Start typing what the business is and select the most specific match, such as " + c_('Dermatologist') + " rather than " + c_('Doctor') + ". Click " + b_('Next') + "."],
   ['rec', 'Recommended', "Choose the category that finishes the sentence “This business is a…”, not “This business has a…”."]]],
 ['step', '2.5', 'Add your location', [
   ['p', "Select " + b_('Yes') + " if customers visit you, enter the full address, then click " + b_('Next') + ". Select " + b_('No') + " if you only travel to customers."]]],
 ['step', '2.6', 'Set your service area', [
   ['p', "Select " + b_('Yes') + " only if you deliver or visit customers, then add the areas you cover. Otherwise select " + b_('No') + ". Keep the area within about 2 hours' drive of your base."]]],
 ['step', '2.7', 'Add your contact details', [
   ['p', "Enter a local phone number and your website URL, then click " + b_('Next') + ". Use a number the business controls and answers, not a call centre line."],
   ['check', "Google shows you one or more verification options."]]],

 ['part', '3', 'Verify the business', 'part-3'],
 ['p', "Google decides which methods you see, and you can't change the list. If video is offered, use it, because Google recommends it for eligible businesses."],
 ['step', '3.1', 'Open the verification screen', [
   ['p', "Search Google for your business name and city while signed in, then select " + b_('Get verified') + " on your profile."]]],
 ['step', '3.2', 'Choose a method', [
   ['table', ['Method', 'What happens', 'Watch out for'], [
     [b_('Business video') + " (recommended)", "You record your premises on your phone and upload it", "One continuous take of at least 30 seconds"],
     ["Phone or text", "You receive a code and enter it", "Automated phone menus can't receive the code"],
     ["Email", "You follow the steps Google emails you", "You need access to that inbox"],
     ["Live video call", "You show a Google representative the same proof", "Runs only during your business hours"],
     ["Postcard", "A 5-digit code arrives by post, usually within 14 days", "The code expires after 30 days"],
   ]],
   ['p', "Source: Google's " + a('verification page', VERIFY) + ", December 2026."]]],
 ['step', '3.3', 'Complete the method', [
   ['p', "For phone, email or postcard, follow the on-screen steps and enter the code. For video, plan three shots before you record:"],
   ['olist', [
     b_('Location:') + " street sign, building number or a neighbouring business.",
     b_('Business:') + " permanent signage showing the same name as your profile.",
     b_('Authority:') + " something only staff can access, such as the storage room or point-of-sale system.",
   ]],
   ['figure', 'gbp-verification-video-shots'],
   ['p', "Then, on your phone, tap " + b_('Get verified → Business video → Next') + " and follow the prompts. Tap " + b_('Upload video') + " when you finish. Keep other people's faces, ID numbers and bank details " + a('out of the recording', VIDEO) + "."]]],
 ['step', '3.4', 'Wait for the review', [
   ['p', "Allow up to 5 business days. If you chose the postcard, leave the name, address and category unchanged until you enter the code. Editing them cancels it."],
   ['rec', 'If the video is rejected', "Tap " + b_('Review issues') + ", fix the item Google names and record again."],
   ['check', "You receive a confirmation email and the " + b_('Get verified') + " button disappears."]]],

 ['part', '4', 'Complete the profile', 'part-4'],
 ['p', "Work from Google Search on a computer: sign in and search your exact business name. The management buttons appear above the results. Select " + b_('Save') + " after each edit."],
 ['figure', 'gbp-profile-edit-buttons'],
 ['step', '4.1', 'Set your opening hours', [
   ['p', "Select " + b_('Edit profile') + ", open the hours section and enter the times customers can reach you. Add special hours for public holidays."]]],
 ['step', '4.2', 'Write your description', [
   ['p', "Go to " + b_('Edit profile → Description') + " and write " + a('up to 750 characters', DESC) + ". Say who you serve, what you do and where you are. Leave out links, prices and offers."]]],
 ['step', '4.3', 'Add your services', [
   ['p', "Select " + b_('Edit services') + ", tick the ones you offer, then use " + b_('Add more services') + " for anything missing. Google shows this button only for " + a('certain categories', SERV) + "."]]],
 ['step', '4.4', 'Add a booking link', [
   ['p', "Select " + b_('Booking → Add link') + " and paste the URL of your appointment page (" + a('Google', BOOK) + "). If the button isn't there, make sure your website field points to a page with a clear way to book."]]],
 ['step', '4.5', 'Turn on WhatsApp or text', [
   ['p', "Go to " + b_('Edit profile → Contact → Chat') + ", select " + b_('WhatsApp') + ", and paste your click-to-chat link (" + a('Google', CHAT) + "):"],
   ['prompt', "https://wa.me/971XXXXXXXXX", 'Your click-to-chat link'],
   ['rec', 'Recommended', "Add this only if someone replies during opening hours. If nobody does, leave it off."]]],
 ['step', '4.6', 'Add your logo and cover photo', [
   ['p', "Select " + b_('Photos') + ", then " + b_('Add a logo') + " and " + b_('Add a cover photo') + ". Use JPG or PNG files between 10 KB and 5 MB, " + a('720 × 720 px or larger', PHOTO) + "."]]],
 ['step', '4.7', 'Add photos of the premises', [
   ['p', "Upload at least one each of the exterior, reception, interior and team. The exterior photo helps people recognise the building. New photos take up to 48 hours to show."]]],
 ['step', '4.8', 'Get your review link', [
   ['p', "Go to " + b_('Read reviews → Get more reviews') + ", then copy the link or save the QR code. The QR code is " + a('available only on a computer', QR) + "."],
   ['rec', 'Do this, not that', "Ask every customer for an honest review. Don't offer a discount or gift, because Google prohibits incentives (" + a('Google', REV) + ")."],
   ['check', "Your profile shows hours, description, services, photos and a way to make contact, with no empty sections."]]],

 ['part', '', 'Worked example: a doctor and her clinic in Dubai', 'worked-example', 'Example'],
 ['p', "Sample Skin Clinic is a fictional clinic in Jumeirah, Dubai, where several doctors practise. Dr. Layla Sample, a dermatologist, is one of them. The clinic has a business profile and she has an individual one. Here's how the two compare, field by field."],
 ['trouble', ['Field', 'Clinic (business profile)', 'Dr. Layla Sample (individual profile)'], [
   ["Name", c_('Sample Skin Clinic'), c_('Dr. Layla Sample')],
   ["Primary category", c_('Skin care clinic'), c_('Dermatologist')],
   ["Address", "The clinic's full address, with floor and suite number", "The same address"],
   ["Service area", "None", "None. She doesn't make home visits"],
   ["Phone", "The clinic's main number", "The clinic's direct line, " + c_('+971 4 XXX XXXX')],
   ["Website", "The homepage, " + c_('sampleskinclinic.example'), "Her bio page, " + c_('sampleskinclinic.example/dr-layla-sample')],
   ["Hours", "When the clinic is open", "Her hours there: Mon–Thu 09:00–17:00, Fri 09:00–12:00"],
   ["Services", "Every service across all its doctors", "Only hers: acne treatment, eczema treatment, psoriasis treatment, mole check, hair loss consultation"],
   ["Description", "The clinic: its specialties, team, location and parking", "Her: licence, specialty, what she treats and languages"],
   ["Booking link", "The clinic's appointment page", "The same page with her name pre-selected"],
   ["Photos", "Exterior, reception, treatment rooms, team", "Headshot, consulting room, clinic entrance, reception"],
   ["Reviews", "About the whole visit, from booking to front desk", "About her care"],
   ["Verification video", "Street sign, clinic signboard, a staff-only area", "The same, plus the door sign or directory showing her name"],
 ]],
 ['sub', 'Why her profile differs from the clinic’s'],
 ['list', [
   b_('Name:') + " Google allows titles such as Dr. and MD. With several doctors at one address, her profile carries only her name, not the clinic's.",
   b_('Category:') + " it describes what she is, not where she works.",
   b_('Hours, services and website:') + " hers, not the clinic's, so patients searching for her see when she's in and what she treats.",
   b_('Phone:') + " patients reach the location, not a call centre.",
   b_('Services:') + " plain names patients search for, with no prices or claims.",
   b_('Photos:') + " no patients in any shot, on either profile.",
 ]],
 ['sub', 'Her description (%d characters)' % len(DESCRIPTION)],
 ['prompt', DESCRIPTION, 'Her description'],
 ['sub', 'Her verification video'],
 ['olist', [
   "The street sign and the building entrance.",
   "The clinic signboard, then the door sign or directory showing " + c_('Dr. Layla Sample') + ".",
   "Her unlocking the consulting room and opening the staff-only storage area. No patients, records or licence numbers in shot.",
 ]],
 ['sub', "Rules that change with the doctor's setup"],
 ['list', [
   b_('Only doctor at a branded clinic:') + " create one shared profile named " + c_('Sample Skin Clinic: Dr. Layla Sample') + ".",
   b_('Two specialties:') + " keep one profile. Google doesn't allow a separate profile per specialisation.",
   b_('Clinic staff such as nurses and receptionists:') + " no individual profiles.",
 ]],
 ['sub', 'Extra checks for doctors'],
 ['list', [
   b_('Wording:') + " Dubai Health Authority (DHA) social media standards ban terms such as “the best”, “100%” and “no side effects” (" + a('Khaleej Times, September 2026', KT) + "). That report doesn't mention Google profiles. Follow the same wording rules anyway.",
   b_('Approval:') + " the UAE health ministry (MOHAP) licenses " + a('healthcare advertising on websites and digital links', MOHAP) + ". Ask the clinic's compliance lead whether the profile needs approval before you publish. Outside the UAE, check your own medical regulator.",
   b_('Review replies:') + " never confirm that a reviewer is a patient. Reply with: " + c_('Thank you for your feedback. Please call the clinic on +971 4 XXX XXXX so we can help.'),
 ]],
 ['check', "Searching " + c_('Dr. Layla Sample Dubai') + " shows her own profile, and searching the clinic's name shows a separate one."],

 ['part', '', 'Common mistakes', 'common-mistakes', 'Avoid these'],
 ['trouble', ['Mistake', 'What happens', 'Fix'], [
   ["Keywords in the business name", "Edits are rejected or the profile is suspended", "Use the name on your signage"],
   ["Creating a second profile", "Reviews and information split across two listings", "Claim the original"],
   ["Signage doesn't match the profile name", "Video verification fails", "Correct the name or the signage, then record again"],
   ["Setting up under an agency's account", "The business loses access when the agency leaves", "Keep the business as primary owner and add the agency as a manager"],
   ["Planning to seed the Q&A section", "Google has " + a('replaced public Q&A', BL) + " with AI answers in Ask Maps", "Put those answers in your description, services and website"],
 ]],

 ['part', '', "Check it's working", 'check-its-working'],
 ['checklist', [
   "Search your business name and city while signed out. The profile appears.",
   "Find it in the Google Maps app. The pin sits on the correct entrance.",
   "Tap the call, website, directions and booking buttons on a phone. Each one works.",
   "Compare the name, address and phone number with your website. They match exactly.",
   "Open your review link in a private window. The review form loads.",
 ]],

 ['part', '', 'What to do next', 'level-up'],
 ['next', [
   ['Give your team access', "Go to " + b_('More → Business Profile settings → People and access') + ", select " + b_('Add') + " and invite each person as a " + b_('Manager') + ". Managers can edit but " + a("can't add users or remove the profile", USERS) + "."],
   ['Ask for your first reviews', "Send the link to recent customers this week and reply to every review."],
   ['Set a monthly check', "Confirm hours, add new photos and update services."],
   ['Doctor in the UAE?', "Read " + a('Google Business Profile for UAE doctors, done right', 'https://vineetonmarketing.com/google-business-profile-doctors-uae/') + " for DHA and DoH advertising rules, review replies and the CLEAR profile check."],
 ]],

 ['part', '', 'How to create a Google Business Profile: common questions', 'faq'],
 ['faq', [
   ['How do I create a Google Business Profile?', "Sign in to a Google Account the business owns, go to business.google.com/add and click " + b_('Add your business to Google') + ". Enter your business name exactly as it appears on your signage, choose the most specific category, add your address or service area, phone number and website, then verify the business. Search Google Maps first: if a profile already exists, claim it instead of creating a second one."],
   ['Is a Google Business Profile free?', "Yes. Creating and verifying a Google Business Profile is free."],
   ['How long does Google Business Profile verification take?', "Google's verification review takes up to 5 business days. A postcard code usually arrives within 14 days and expires after 30 days."],
   ['Can I create a Google Business Profile without a shop or office?', "Yes, if you travel to customers. Create a service-area profile and hide your address. Online-only businesses with no in-person contact aren't eligible, and Google doesn't accept a virtual office or P.O. box as an address."],
   ['Should I create a Google Business Profile for myself or for my business?', "Start with the business: one profile per location, under the name on your signage. Then add an individual profile for each public-facing professional customers search for by name, such as a doctor or lawyer. The only practitioner at a branded location creates one shared profile instead of two."],
   ['Can a doctor have their own Google Business Profile?', "Yes. A doctor who is one of several at a clinic can have their own profile, separate from the clinic's. The only doctor at a branded clinic shares one profile named in the form " + c_('Brand: Practitioner name') + "."],
   ['Why is my business not showing on Google Maps?', "Check that the profile is verified: the " + b_('Get verified') + " button disappears once it is. Then search your business name and city while signed out. New photos can take up to 48 hours to show."],
 ]],

 ['part', '', 'Sources', 'sources', 'References'],
 ['p', "Menu paths and limits were checked against these pages in December 2026. Where a guide and Google's help pages differ, this guide follows Google."],
 ['list', [
   a('Google Business Profile Help: Add or claim your Business Profile', ADD),
   a('Google Business Profile Help: Guidelines for representing your business', GUIDE),
   a('Google Business Profile Help: Verify your business', VERIFY),
   a('Google Business Profile Help: Video verification', VIDEO),
   a('Google Business Profile Help: Booking links', BOOK),
   a('Google Business Profile Help: Chat', CHAT),
   a('Google Business Profile Help: Reviews', REV),
   a('Semrush: Google Business Profile guide', SEMRUSH),
   a('SEO.com: How to create a Google Business Profile', SEOCOM),
   a('Coursera: Google Business Profile tutorial', COURSERA),
 ]],
]

json.dump(b, open(sys.argv[1], 'w', encoding='utf-8'), ensure_ascii=False, indent=0)
