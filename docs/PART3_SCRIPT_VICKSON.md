# Part 3: Pricing Plans, Live Search & Cart (Vickson), 1:30 (3:00 to 4:30)

Format: **SAY** is what you speak. **[SCREEN]** is what you tell the screen controller (Wan/Romeo) to click.
Rule: say the cue line out loud *first*, then speak your explanation while they click.

---

## 0:00 to 0:20: Plans

**SAY:** "Thanks Izzat. Now let's look at how students actually pay for MindSync. Screen controller, please scroll down to the **Plans** section."

**[SCREEN]** Click **Plans** in the navbar (or scroll to `#plans`). Stop when all 3 cards are visible.

**SAY:** "We have three plans. First, the **Monthly Plan at RM29**, our most popular: one printed pocket pack every month, plus full web app access, with delivery included. Second, **Single Packs at RM14.90 each**, for students who only need one subject. Third, the **School and Tuition Bulk Plan at RM22 per student**, built for schools and tuition centres."

**[SCREEN]** Hover the mouse over each card as you name it (Monthly, then Single, then Bulk).

---

## 0:20 to 0:55: Live search & filters

**SAY:** "Now let's find a pack. Please click **Packs** in the navbar."

**[SCREEN]** Click **Packs** (scrolls to `#packs`).

**SAY:** "Search is live: results update as you type, with no page reload. Please type **'math'** in the search box."

**[SCREEN]** Click the search box, type `math`. Pause 2 seconds so the grid visibly filters.

**SAY:** "The matching packs appear instantly with the keyword highlighted. Now clear that, and let's use the category chips. Please click **Sciences**."

**[SCREEN]** Clear the search box (or click **Clear**). Click the **Sciences** chip.

**SAY:** "And here are our **Form 4 and Form 5** filters. Click **Form 4**, and you only see Form 4 packs. Now **Form 5**."

**[SCREEN]** Click **Form 4**, wait 2 seconds, click **Form 5**, wait 2 seconds, then click **All Forms** and **All** to reset.

---

## 0:55 to 1:30: Add to cart

**SAY:** "Now let's buy one. Pick any single pack and click **Add to cart**."

**[SCREEN]** Click **Add to cart** on **one** Single Pack (any card). **Do not add a second one.** A toast appears ("Added ...") and the badge on the cart icon turns to 1. The drawer does NOT open by itself.

**SAY:** "See the confirmation and the badge count update. Now please open the **cart icon** at the top right."

**[SCREEN]** Click the **cart icon** (top right of the navbar). The drawer slides in. Point the cursor at the pack line (RM14.90 each) and the **Subtotal**.

**SAY:** "The total is live. Press plus to make it two packs and it recalculates to RM29.80 immediately."

**[SCREEN]** Click **+** once in the drawer. Pause 2 seconds on the new subtotal. Then click **−** to go back to 1 pack (so Bryan's guest checkout demo stays simple).

**SAY:** "Now I'll hand over to Bryan, who will show what happens when we click Checkout as a guest."

**[SCREEN]** Leave the drawer open with 1 pack in it. **Do not click Checkout.** Bryan will.

---

## Quick checklist for the screen controller (send before the demo)

1. Start on the homepage, cart **empty**, language **EN**, **Light** mode (Izzat may leave it otherwise, so just don't touch it).
2. Order of clicks: Plans, hover the 3 cards, Packs, type `math`, Sciences, Form 4, Form 5, reset, Add to cart (1 Single Pack), **cart icon**, **+**, **−**, stop with the drawer open.
3. Don't click Checkout. That is Bryan's cue.

## Backup lines (if something lags)

- If search is slow: "The results load from the database in real time, give it a second."
- If the pack grid is empty or `math` finds nothing on the live site: ask them to type **'bio'** or click a category chip instead.
- If the local site is needed: "Switching to our local XAMPP backup, same site."

## Timing

About 210 words spoken, comfortably 1:30 at a calm pace. If you run long, drop the Form 5 click and the **+ / −** step.

## Rehearse before the day

Run it once on the real site with the screen controller. Tested locally on sample data: `math` returns 4 packs (Mathematics and Additional Mathematics, Form 4 and 5), and **+** shows RM29.80. Re-check on the real site, since its data comes from the database.
