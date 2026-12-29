<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_page_top([
    'type' => 'CollectionPage',
    'slug' => 'nickel-alloy-bars',
    'parent' => ['Products', 'nickel-alloy'],
    'name' => 'Bars',
    'title' => 'Nickel Alloy Bar: Round, Flat, Square and Hexagon — EXOMET ALLOYS',
    'description' => 'Nickel alloy bar in Monel, Inconel, Incoloy and Hastelloy. Round to 600 mm, flat, square and hexagon. Finish, heat treatment, testing and cut lengths in bulk.',
    'h1' => 'Nickel Alloy Bar',
    'lead' => 'Round, flat, square and hexagon bar for machining, forging and frames. Full lengths or cut to your blank size.',
    'photo' => ['nickel-alloy-round-bars-2', 'Round and hexagon nickel alloy bar'],
]);
ex_group_cards('bars');
?>
<h2>Choose the shape that wastes least</h2>
<p>Nickel alloy chips are worth a fraction of the bar they came from. Start from the finished part and pick the shape closest to it. Round for turning, hexagon for nuts and plugs, square for blocks, flat for brackets. For parts above about 250 mm, compare with a <a href="/forgings">forging</a>.</p>
<h2>Condition: the word that is most often missing</h2>
<?php ex_table(['Condition', 'What you get', 'Typical alloys'], [
    ['Annealed', 'Soft and easy to machine or bend', 'All grades'],
    ['Hot finished', 'Rough skin, medium strength, lowest price', '<a href="/monel-400">Monel 400</a>, <a href="/inconel-600">Inconel 600</a>'],
    ['Cold drawn', 'Close size and higher strength', '<a href="/monel-r-405">Monel R-405</a>, <a href="/inconel-625">Inconel 625</a>'],
    ['Aged', 'Full strength, slow to machine', '<a href="/inconel-718">Inconel 718</a>, <a href="/monel-k-500">Monel K-500</a>, <a href="/incoloy-925">Incoloy 925</a>'],
]); ?>
<h2>Order plan for a machine shop</h2>
<ul>
  <li>Send the drawing with the blank size you think is right. We may suggest a stock size.</li>
  <li>Fix the number of pieces per bar, so that no useless ends are left.</li>
  <li>Ask for the heat number on each blank if your customer needs traceability.</li>
</ul>
<?php ex_page_end('nickel-alloy-bars', 'Send your list for a price');
