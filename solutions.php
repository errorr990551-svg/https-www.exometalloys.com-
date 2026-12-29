<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_page_top([
    'type' => 'CollectionPage',
    'slug' => 'solutions',
    'name' => 'Industries',
    'title' => 'Nickel Alloys by Industry: Which Grade for Which Part — EXOMET ALLOYS',
    'description' => 'Nickel alloy buying guides for oil and gas, petrochemical, power, marine, aerospace, heat treatment and more. Which grade for which part, and how to order in bulk.',
    'h1' => 'Alloys by Industry',
    'lead' => 'Pick your industry. Each page lists the usual parts, the alloy for each one and what a bulk order has to say.',
]);
ex_link_cards(EX_INDUSTRIES);
?>
<h2>Your industry is not on the list?</h2>
<p>Metals do not know which industry they work in. They feel heat, load and whatever touches them. Send us these five facts, and we will suggest one or two alloys to price:</p>
<ol>
  <li>What touches the metal, and how strong it is</li>
  <li>The lowest and highest temperature</li>
  <li>The pressure or load</li>
  <li>The metal you use now, and how it failed</li>
  <li>The number of parts per year</li>
</ol>
<p>Your engineer should confirm the final choice. For drugs, food and water treatment, start with the <a href="/chemical-processing">chemical processing</a> page.</p>
<?php ex_page_end('solutions', 'Describe your job');
