<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/page.php';
$faq = [
    'What is hydrotesting, or a hydrostatic test?' => 'A pressure test with water. The pipe or vessel is filled, pumped to a pressure above its working pressure, and held there. If nothing leaks and the gauge stays steady, it passes.',
    'Is a hydrotest the same as a hydrostatic test?' => 'Yes. Hydrotest and hydro test are short names for it.',
    'What is the hydrotest procedure for piping?' => 'Check that the welds are inspected and the supports can carry the weight of water. Take out or block off instruments and relief valves. Fill from the low point and let air out at the high points. Raise the pressure in steps, hold, look at every joint, then lower it slowly and drain with the vents open.',
    'Which liquid is used?' => 'Clean water in most cases. For nickel alloys and stainless steel, many specifications limit the chloride in the water, often to 50 ppm. Where water could freeze or do harm, the code may allow another safe liquid.',
    'Is a hydrotest dangerous?' => 'It can be. Caps and plugs can fly off if they are not fitted well, and trapped air makes that worse. Keep people away while the pressure goes up, use a relief valve and a checked gauge, and never tighten a joint under pressure.',
    'Why use water and not air?' => 'Safety. Water hardly shrinks under pressure, so it stores little energy. If a pipe bursts, the pressure drops at once. Compressed air would burst out with great force.',
    'Can a hydrostatic test damage the pipe?' => 'Not at the right pressure. Damage comes from going above the stress limit, from water that freezes inside, or from dirty or salty water left in the pipe.',
    'Is hydrotesting a pipeline different?' => 'The idea is the same, but long pipelines are tested in sections and held for hours, commonly 8, because temperature changes move the pressure. The pipeline code for your country sets the numbers. Household plumbing follows the local plumbing code.',
    'What is an external pressure test?' => 'Water presses on the outside of the pipe to see if it will collapse. Buyers of well casing and deep-sea pipe ask for it. Normal pipe standards do not include it, so agree it before the order.',
    'Do I need both a hydrostatic and an eddy current test?' => 'Check your standard. Some pipe standards accept either one. They find different things, so for critical service many buyers ask for both.',
    'Is your pipe tested?' => 'Yes. Every lot of pipe and tube we supply gets hydrostatic, ultrasonic and eddy current testing. Chemistry is checked too.',
    'How do I buy a large lot of tested pipe?' => 'Give the pipe standard, the test pressure and holding time, the random or cut lengths, and the certificate you need. Ask for the test results listed by heat and lot. If an inspector must see the test, order it at the start, because it changes the mill plan.',
];
ex_page_top([
    'slug' => 'hydrostatic-testing',
    'name' => 'Hydrostatic Testing',
    'title' => 'Hydrostatic Test for Pipe: Steps and Pressure — EXOMET ALLOYS',
    'description' => 'What a hydrostatic test is, how it is done step by step, how to work out the test pressure for a pipe, and what to ask for when you buy nickel alloy pipe.',
    'h1' => 'Hydrostatic Testing of Pipe and Tube',
    'lead' => 'In a hydrostatic test, a pipe is filled with water, put under pressure and checked for leaks. Here is how it works, how the pressure is worked out, and what to ask for when you buy pipe.',
    'faq' => $faq,
]);
?>
<h2>How the test is done</h2>
<ol>
  <li><strong>Seal and fill.</strong> Both ends are closed and the pipe is filled with clean water. All the air is let out.</li>
  <li><strong>Raise the pressure.</strong> A pump brings it up slowly to the test pressure.</li>
  <li><strong>Hold.</strong> The pressure stays there while someone looks for drops, wet spots or a falling gauge.</li>
  <li><strong>Release and dry.</strong> The pressure is let down, and the pipe is drained and dried.</li>
</ol>
<p>A pipe that leaks is rejected. Take care with step 1: trapped air makes the test unsafe and can hide a small leak.</p>

<h2>How the test pressure is worked out</h2>
<p>For a straight pipe, the usual formula is:</p>
<p class="xi-note"><strong>P = 2 × S × t ÷ D</strong><br>P is the test pressure, S is the stress allowed for the metal, t is the thinnest wall and D is the outside diameter.</p>
<p><strong>Example.</strong> A pipe has a 60.3 mm outside diameter and its thinnest wall is 3.4 mm. The order allows a stress of 150 MPa. The test pressure is 2 × 150 × 3.4 ÷ 60.3 = 16.9 MPa, or about 169 bar.</p>
<p>The stress to use comes from the pipe's own standard and changes with the alloy and its heat treatment. Do not copy it from another grade.</p>
<p>For seamless nickel alloy pipe, ASTM B829 sets the normal mill test at 1,000 psi (6.9 MPa), held for at least 5 seconds, as long as the stress limit is not passed. If you need a higher pressure, agree it before the order.</p>

<h2>Mill test and site test</h2>
<p>These two are often mixed up. A mill certificate does not replace the test on the finished line.</p>
<?php ex_table(['Question', 'Mill test', 'Site test'], [
    ['What is tested?', 'Each length of new pipe', 'The finished line, with its welds and flanges'],
    ['Who does it?', 'The pipe maker', 'The contractor'],
    ['How high?', 'Set by the pipe standard, such as ASTM B829', 'Usually 1.5 times the design pressure for process piping (ASME B31.3)'],
    ['How long?', 'Seconds', 'At least 10 minutes in ASME B31.3, and often longer by contract'],
    ['What does it prove?', 'The pipe itself does not leak', 'The whole system does not leak'],
]); ?>

<h2>Water matters with nickel alloys</h2>
<p>Use clean water with little chloride in it, then drain and dry the pipe soon after the test. Water left standing for weeks can pit stainless steel, and even Monel. If the line will stay empty before start-up, dry it properly.</p>

<h2>What the test cannot show</h2>
<p>A hydrostatic test finds leaks and walls that are too weak. It does not find a crack that has not gone through the wall yet. That is the job of <a href="/eddy-current-testing">eddy current testing</a>, for thin tube, or ultrasonic testing, for thicker pipe.</p>

<h2>What to write in your pipe order</h2>
<ul>
  <li>The pipe standard, such as ASTM B444 for Inconel 625</li>
  <li>The test pressure, if you need more than the standard asks for</li>
  <li>Which other tests you want: eddy current, ultrasonic or both</li>
  <li>Whether an inspector will watch. TUV, SGS, Lloyd's Register, Bureau Veritas or DNV can be arranged.</li>
  <li>That the test result must be on the EN 10204 3.1 certificate</li>
</ul>
<p>We supply <a href="/nickel-alloy-seamless-pipe-tube">seamless</a>, <a href="/nickel-alloy-welded-pipe-tube">welded</a> and <a href="/nickel-alloy-thick-walled-pipe">thick-walled</a> pipe in Monel, Inconel, Incoloy and Hastelloy.</p>

<h2>Common questions</h2>
<?php ex_faq($faq); ?>
<?php ex_guide_cta('Get a price for tested pipe'); ?>
<?php ex_page_bottom();
