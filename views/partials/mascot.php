<?php

declare(strict_types=1);

$class = $class ?? '';
?>
<svg viewBox="0 0 240 250" class="mascot overflow-visible <?= h($class) ?>" role="img" aria-label="A rupee coin character wonders about a question, gets the answer and jumps for joy">
  <ellipse class="mascot-shadow fill-navy-900/15" cx="120" cy="232" rx="58" ry="9" />
  <g class="mascot-body">
    <path d="M98 178 V214 M142 178 V214" class="stroke-navy-900" stroke-width="9" stroke-linecap="round" fill="none" />
    <ellipse class="fill-navy-900" cx="92" cy="218" rx="15" ry="8" />
    <ellipse class="fill-navy-900" cx="148" cy="218" rx="15" ry="8" />

    <g class="mascot-bob">
      <path class="mascot-arm-l stroke-navy-900" d="M62 132 Q36 122 32 98" stroke-width="9" stroke-linecap="round" fill="none" />
      <path class="mascot-arm-r stroke-navy-900" d="M178 132 Q204 122 208 98" stroke-width="9" stroke-linecap="round" fill="none" />

      <circle class="fill-green-700" cx="120" cy="128" r="72" />
      <circle class="fill-green-400" cx="120" cy="120" r="72" />
      <circle cx="120" cy="120" r="59" fill="none" stroke-width="5" class="stroke-green-300" />
      <path d="M68 90 Q80 66 104 56" fill="none" stroke="#fff" stroke-opacity="0.6" stroke-width="6" stroke-linecap="round" />

      <g class="mascot-eyes">
        <ellipse cx="97" cy="108" rx="16" ry="19" fill="#fff" />
        <ellipse cx="143" cy="108" rx="16" ry="19" fill="#fff" />
        <g class="mascot-pupils">
          <circle class="fill-navy-900" cx="99" cy="111" r="8" />
          <circle class="fill-navy-900" cx="145" cy="111" r="8" />
          <circle cx="102" cy="108" r="2.5" fill="#fff" />
          <circle cx="148" cy="108" r="2.5" fill="#fff" />
        </g>
      </g>

      <circle class="fill-green-600/45" cx="76" cy="136" r="8" />
      <circle class="fill-green-600/45" cx="164" cy="136" r="8" />
      <path class="mascot-smile stroke-navy-900" d="M107 140 Q120 152 133 140" stroke-width="5" stroke-linecap="round" fill="none" />
      <path class="mascot-mouth fill-navy-900" d="M104 138 Q120 166 136 138 Z" />
      <text x="120" y="186" text-anchor="middle" class="font-display fill-green-700 text-[26px] font-extrabold">₹</text>
    </g>
  </g>

  <g class="mascot-bubble-ride">
    <g class="mascot-bubble">
      <circle cx="166" cy="84" r="3.5" fill="#fff" />
      <circle cx="175" cy="71" r="5.5" fill="#fff" />
      <circle cx="202" cy="38" r="28" fill="#fff" stroke-width="3" class="stroke-navy-100" />
      <text class="mascot-question font-display fill-navy-900 text-[36px] font-extrabold" x="202" y="51" text-anchor="middle">?</text>
      <path class="mascot-tick" d="M189 39 l9 9 l17 -19" fill="none" stroke-width="7" stroke-linecap="round" stroke-linejoin="round" />
    </g>
  </g>
</svg>
