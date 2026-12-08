"""Builds content/guides/deploy-website-claude-code-github-vercel.json from the approved Word draft (8 Dec 2026).
Usage: python3 build-deploy-claude-code-github-vercel.py <out.json>
Block types are rendered by wordpress/build/pages/guides.php."""
import json, sys

def a(text, href):
    return '<a href="%s">%s</a>' % (href, text)

QS = 'https://code.claude.com/docs/en/web-quickstart'
VG = 'https://vercel.com/docs/git'
R = '<strong>my-site</strong>'

b = [
 ['intro', "This guide takes you from an empty GitHub account to a live Claude Code website on its own web address. It's written for complete beginners: no terminal and no coding, you work entirely in your web browser, and nothing goes live until you say so."],

 ['part', '', 'At a glance', 'at-a-glance'],
 ['figure', 'claude-code-github-vercel-flow'],
 ['p', "Your Claude Code website passes through three tools. Claude never changes your live site directly: every change passes through GitHub, and only a merge makes it live."],

 ['part', '', 'Before you start', 'before-you-start'],
 ['kit', [
   ['A Claude plan that includes Claude Code', "Pro, Max, Ultra or Team. " + a('Claude Code in the browser works on these plans', QS) + ", and on Enterprise seats that include Claude Code."],
   ['A free GitHub account', "From " + a('github.com', 'https://github.com') + "."],
   ['A Vercel account', "You create it in Part 5 with your GitHub login."],
   ['Plan check', "Vercel's free Hobby plan is for " + a('personal, non-commercial sites only', 'https://vercel.com/docs/limits/fair-use-guidelines') + ". A business or client site needs Vercel Pro."],
   ['One rule', "Never paste passwords or API keys into the chat or into your website's files."],
   ['Time', "About 45 minutes the first time."],
 ]],
 ['sub', "Five words you'll see"],
 ['glossary', ['Word', 'What it means'], [
   ['<strong>Repository (repo)</strong>', "Your website's folder on GitHub. Every past version is saved."],
   ['<strong>Branch</strong>', "A safe copy where Claude makes changes without touching the live site."],
   ['<strong>Pull request (PR)</strong>', "A request to bring a branch's changes into the main version. You review it first."],
   ['<strong>Merge</strong>', "Accepting the pull request. In this setup, merging puts the change live."],
   ['<strong>Preview</strong>', "A test link Vercel makes for every branch, so you can check a change before it goes live."],
 ]],

 ['part', '1', 'Create a home for your website on GitHub', 'part-1'],
 ['figure', 'github-new-repository-steps'],
 ['step', '1.1', 'Open the new repository page', [
   ['p', "Sign in to GitHub, then go to " + a('github.com/new', 'https://github.com/new') + "."]]],
 ['step', '1.2', 'Name it', [
   ['p', "Type a short name with no spaces, such as " + R + "."]]],
 ['step', '1.3', 'Choose Private', [
   ['rec', 'Recommended', "Private. Only you can see the files, and the website itself is still public once it's online. Keep it under your personal account: Vercel's free plan " + a("can't deploy private repos owned by a GitHub organization", VG) + "."]]],
 ['step', '1.4', 'Add a README file', [
   ['p', "Turn on the option to add a README. Claude Code " + a('needs a repository with a README to start a new project', QS) + "."]]],
 ['step', '1.5', 'Click Create repository', [
   ['check', "You land on your new repository's page. It shows one file, <strong>README.md</strong>."]]],

 ['part', '2', 'Connect Claude Code to GitHub', 'part-2'],
 ['step', '2.1', 'Open Claude Code in your browser', [
   ['p', "Go to " + a('claude.ai/code', 'https://claude.ai/code') + " and sign in with your Claude account. Nothing to install: " + a('Claude Code runs in the cloud from here', QS) + "."]]],
 ['step', '2.2', 'Connect GitHub', [
   ['p', "Claude asks you to connect GitHub. Follow the prompt, approve the request on GitHub's page, and you're sent back to Claude."]]],
 ['step', '2.3', 'Install the Claude GitHub App on your repository', [
   ['p', "Claude can work in a private repository only " + a('after the Claude GitHub App is installed on it', QS) + ". When GitHub asks which repositories, choose <strong>Only select repositories</strong> and pick " + R + ". Click <strong>Install</strong>."],
   ['rec', 'Do this, not that', "Select only " + R + ", not all repositories. Claude needs just this one, and you can add more later."]]],
 ['step', '2.4', 'Keep the Default environment', [
   ['p', "On Pro, Max and Ultra plans, Claude creates an environment called <strong>Default</strong> for you, and it works as is for a first project. On a Team plan you may see a form instead: keep the filled-in values and click <strong>Create &amp; finish</strong>."],
   ['check', "Click the repository selector below the message box. " + R + " is in the list."]]],

 ['part', '3', 'Ask Claude Code to build your website', 'part-3'],
 ['figure', 'claude-code-new-task-steps'],
 ['step', '3.1', 'Pick your repository', [
   ['p', "At " + a('claude.ai/code', 'https://claude.ai/code') + ", click the repository selector below the message box and choose " + R + "."]]],
 ['step', '3.2', 'Choose Accept edits', [
   ['p', "In the permission mode control, choose <strong>Accept edits</strong>."],
   ['rec', 'Recommended', "Accept edits. Claude " + a('works through the task without stopping to ask you', QS) + ", and nothing goes live until you merge in Part 4, so it's safe."]]],
 ['step', '3.3', 'Describe your website', [
   ['p', "Copy this message into the box and replace the parts in brackets:"],
   ['prompt', "Build a simple one-page website for [your name or business]. Use plain HTML and CSS only, with no frameworks and no build step. Put index.html in the main folder of the repository. Include a headline, a short About section, three services, and a contact link to [your email]. Make it clean and modern, and make sure it works on phones."],
   ['rec', 'Do this, not that', "Ask for plain HTML and CSS for your first site, not a framework like Next.js. A plain site has nothing to build, so Vercel puts it online without any settings to change."]]],
 ['step', '3.4', 'Press Enter and wait', [
   ['p', "Claude writes the files, then saves them to a new branch on GitHub. You can watch or come back later: " + a('the work carries on if you close the tab', QS) + "."],
   ['check', "The <strong>Changes</strong> card beside the chat shows how many lines Claude added. Click the numbers to see what it wrote."]]],

 ['part', '4', 'Save the first version', 'part-4'],
 ['step', '4.1', 'Create the pull request', [
   ['p', "On the <strong>Changes</strong> card, click <strong>Create PR</strong>. Claude " + a('writes the title and description for you', QS) + "."]]],
 ['step', '4.2', 'Open the pull request on GitHub', [
   ['p', "Click the link Claude gives you. You can also open your repository on GitHub and click the <strong>Pull requests</strong> tab."]]],
 ['step', '4.3', 'Merge it', [
   ['p', "Click <strong>Merge pull request</strong>, then <strong>Confirm merge</strong>."],
   ['rec', 'Recommended', "Merge the first version straight away. From Part 6 on, you check a preview before every merge."],
   ['check', "Your repository's main page now lists <strong>index.html</strong> next to <strong>README.md</strong>."]]],

 ['part', '5', 'Put your website online with Vercel', 'part-5'],
 ['step', '5.1', 'Sign up for Vercel with GitHub', [
   ['p', "Go to " + a('vercel.com', 'https://vercel.com') + ", click <strong>Sign Up</strong>, pick the Hobby plan for a personal site, and continue with GitHub."],
   ['rec', 'Do this, not that', "Sign up with your GitHub login, not an email and password. Vercel " + a('checks that the person behind each change is the account owner', VG) + ", and your GitHub login makes that match automatic."]]],
 ['step', '5.2', 'Open the import page', [
   ['p', "Go to " + a('vercel.com/new', 'https://vercel.com/new') + ". The <strong>New Project</strong> button on your dashboard opens the same page."],
   ['figure', 'vercel-import-project-steps']]],
 ['step', '5.3', 'Let Vercel see your repository', [
   ['p', "If " + R + " isn't in the list, connect GitHub and install Vercel's GitHub app when asked. Choose <strong>Only select repositories</strong> and pick " + R + "."],
   ['check', R + " appears in the list of repositories."]]],
 ['step', '5.4', 'Click Import', [
   ['p', "Click <strong>Import</strong> next to " + R + "."]]],
 ['step', '5.5', 'Click Deploy', [
   ['p', "Leave every setting as it is. The page " + a('lets you change the name, framework, folder, build settings and environment variables', VG) + ", and a plain HTML site needs none of them."],
   ['check', "Vercel shows a success screen with a small picture of your site. Click it to open your live address, which ends in <strong>.vercel.app</strong>. Open it on your phone too."]]],

 ['part', '6', 'Make your next change', 'part-6'],
 ['p', "Every change after the first follows the same loop: ask, preview, merge."],
 ['figure', 'claude-code-change-loop'],
 ['p', "If the preview looks wrong, you loop back through Claude as many times as you like. Your live site only changes when you merge."],
 ['step', '6.1', 'Start a new task in Claude Code', [
   ['p', "At " + a('claude.ai/code', 'https://claude.ai/code') + ", pick " + R + " and describe the change. For example:"],
   ['prompt', 'Change the headline to "Marketing that brings in patients".']]],
 ['step', '6.2', 'Create the pull request', [
   ['p', "When Claude finishes, click <strong>Create PR</strong> on the <strong>Changes</strong> card."]]],
 ['step', '6.3', 'Open the preview', [
   ['p', "On the pull request page on GitHub, Vercel's bot posts a comment with a <strong>Preview</strong> link. Open it on your laptop and your phone. Vercel builds " + a('a preview for every change', VG) + ", and previews never touch your live site."],
   ['figure', 'github-pull-request-preview-steps']]],
 ['step', '6.4', 'Ask for fixes in the same chat', [
   ['p', "If something looks wrong, tell Claude in the same session. " + a('The session stays open after the pull request', QS) + ", and each fix updates the same preview."]]],
 ['step', '6.5', 'Merge to go live', [
   ['p', "On the pull request, click <strong>Merge pull request</strong>, then <strong>Confirm merge</strong>. Vercel " + a('puts the merged version live on your main address', VG) + "."],
   ['check', "Your <strong>.vercel.app</strong> address shows the change within a few minutes."]]],

 ['part', '', 'If something goes wrong', 'troubleshooting'],
 ['trouble', ['What you see', 'Why', 'Fix'], [
   [R + " isn't in Claude's repository list", "The Claude GitHub App isn't installed on it", a('Install the Claude GitHub App', 'https://github.com/apps/claude/installations/new') + " and include " + R],
   [R + " isn't in Vercel's list", "Vercel's GitHub app can't see it", "On GitHub, open <strong>Settings → Applications → Installed GitHub Apps → Vercel → Configure</strong> and add " + R],
   ["Your live address shows a 404 page", "index.html isn't in the main folder", "Ask Claude to move index.html to the top folder, then merge again"],
   ["Vercel won't deploy your private repository", "It belongs to a GitHub organization, which the free plan " + a("can't deploy", VG), "Create the repository under your personal account, or upgrade to Vercel Pro"],
   ["The live site doesn't show your change", "The pull request isn't merged yet. Previews never change the live site", "Merge the pull request"],
   ["\"Claude Code isn't available on your account\"", "Your plan or seat doesn't include Claude Code", "Upgrade your plan, or " + a('ask your Team owner for a seat that includes it', QS)],
 ]],

 ['part', '', "Check it's working", 'check-its-working'],
 ['checklist', [
   "Your <strong>.vercel.app</strong> address loads your site on your laptop and your phone.",
   "Ask Claude to add the words <em>Test change</em> to the footer, then create the pull request. <strong>Pass:</strong> the Vercel preview link shows the words and your live site doesn't.",
   "Merge that pull request. <strong>Pass:</strong> your live site shows the words within a few minutes. Then ask Claude to remove them the same way.",
 ]],

 ['part', '', 'Level up', 'level-up'],
 ['next', [
   ['Use your own domain', "Add it in your Vercel project's <strong>Domains</strong> settings. Merges then go live on your domain."],
   ['Let Claude read your Vercel builds', "In Claude, open <strong>Settings → Connectors → Add custom connector</strong>, name it Vercel and use the URL https://mcp.vercel.com. Claude can then " + a('check deployments and read build logs', 'https://vercel.com/docs/agent-resources/vercel-mcp') + " when something breaks."],
   ['Add a database or logins', "Ask Claude to rebuild the site with Next.js when you need them. Vercel detects it and builds it for you."],
   ['Work on your own computer', "When you're comfortable, " + a('install Claude Code in the terminal', 'https://code.claude.com/docs/en/install') + ". The same GitHub and Vercel setup keeps working."],
 ]],

 ['part', '', 'Questions about Claude Code websites', 'faq'],
 ['faq', [
   ['Can Claude Code build a website?', "Yes. Describe the site in plain English at " + a('claude.ai/code', 'https://claude.ai/code') + " and Claude Code writes the files, saves them to a new branch in your GitHub repository and prepares a pull request for you to review. This guide builds a one-page site in plain HTML and CSS, and you can ask for more pages later."],
   ['Do I need to know how to code to make a website with Claude Code?', "No. You describe what you want and check the result on a preview link. Every step in this guide happens in your web browser, with no terminal and nothing to install."],
   ['What does a Claude Code website cost?', "You need a Claude plan that includes Claude Code: Pro, Max, Ultra or Team. GitHub is free, and Vercel's Hobby plan hosts " + a('personal, non-commercial sites', 'https://vercel.com/docs/limits/fair-use-guidelines') + " for free. A business or client site needs Vercel Pro, and a custom domain is bought separately."],
   ['Where is my Claude Code website hosted?', "On Vercel. Your files live in your GitHub repository, and Vercel builds the site and serves it at a <strong>.vercel.app</strong> address. Every merge into the main branch updates the live site."],
   ['Can I use my own domain?', "Yes. Add it in your Vercel project's <strong>Domains</strong> settings and follow Vercel's DNS instructions. After that, every merge goes live on your domain."],
   ['Can I change the website later without breaking it?', "Yes. Each change goes to its own branch with its own Vercel preview link. Your live site changes only when you merge the pull request, and GitHub keeps every earlier version if you need to go back."],
 ]],
]

json.dump(b, open(sys.argv[1], 'w', encoding='utf-8'), ensure_ascii=False, indent=0)
