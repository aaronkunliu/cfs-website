# CMOS Image Sensor Pixel Architecture

**Keywords**: cmos image sensor pixel architecture,4t pixel shared readout,correlated double sampling cds,pixel source follower,rolling global shutter

---

**A CMOS image sensor pixel converts photons to a clean digital signal through a five-stage chain built entirely around canceling one specific noise source, kTC reset noise, that would otherwise dominate the image at low light — everything from the pinned photodiode's physics to the correlated double sampling readout scheme exists to protect that one noise-cancellation trick.** The now-standard 4T (four-transistor) pixel architecture represents a photodiode, a transfer transistor, a reset transistor, a source-follower amplifier, and a row-select transistor working as a single signal chain: photons generate charge in the photodiode during integration, the transfer transistor moves that charge to a separate floating-diffusion node, the source follower converts that charge to a voltage, and the select transistor gates the result onto the column line for readout — a sequence engineered specifically so that the reset step and the signal-read step can be measured and subtracted from each other before the noise they'd otherwise carry ever reaches the output.

<svg viewBox="0 0 760 480" xmlns="http://www.w3.org/2000/svg" font-family="-apple-system,Segoe UI,Roboto,sans-serif">
<rect x="0" y="0" width="760" height="480" fill="#0d1117"/>
<text x="380" y="32" fill="#e6edf3" font-size="20" font-weight="700" text-anchor="middle">The 4T Pixel Signal Chain</text>
<text x="380" y="53" fill="#8b98a5" font-size="12.5" text-anchor="middle">five stages, one purpose: separate the reset measurement from the signal measurement</text>

<rect x="40" y="90" width="130" height="80" rx="6" fill="#132f4c" stroke="#58a6ff" stroke-width="1.5"/>
<text x="105" y="116" fill="#79c0ff" font-size="11.5" font-weight="700" text-anchor="middle">Photodiode</text>
<text x="105" y="136" fill="#9ecbff" font-size="9" text-anchor="middle">photons → charge</text>
<text x="105" y="152" fill="#9ecbff" font-size="9" text-anchor="middle">during integration</text>
<path d="M170 130 L200 130" stroke="#6b7684" stroke-width="1.5"/>

<rect x="205" y="90" width="130" height="80" rx="6" fill="#5a3216" stroke="#ffa657" stroke-width="1.5"/>
<text x="270" y="116" fill="#ffa657" font-size="11.5" font-weight="700" text-anchor="middle">Transfer (TX)</text>
<text x="270" y="136" fill="#ffe0b2" font-size="9" text-anchor="middle">moves charge to</text>
<text x="270" y="152" fill="#ffe0b2" font-size="9" text-anchor="middle">floating diffusion</text>
<path d="M335 130 L365 130" stroke="#6b7684" stroke-width="1.5"/>

<rect x="370" y="90" width="130" height="80" rx="6" fill="#14532d" fill-opacity="0.55" stroke="#3fb950" stroke-width="1.5"/>
<text x="435" y="116" fill="#6ee7b7" font-size="11.5" font-weight="700" text-anchor="middle">Reset (RST)</text>
<text x="435" y="136" fill="#a8e6c3" font-size="9" text-anchor="middle">clears node to VDD</text>
<text x="435" y="152" fill="#a8e6c3" font-size="9" text-anchor="middle">before each sample</text>
<path d="M500 130 L530 130" stroke="#6b7684" stroke-width="1.5"/>

<rect x="535" y="90" width="100" height="80" rx="6" fill="#3b2e58" stroke="#a371f7" stroke-width="1.5"/>
<text x="585" y="116" fill="#d2b8ff" font-size="11" font-weight="700" text-anchor="middle">Source</text>
<text x="585" y="130" fill="#d2b8ff" font-size="11" font-weight="700" text-anchor="middle">Follower</text>
<text x="585" y="150" fill="#e9d5ff" font-size="9" text-anchor="middle">charge → voltage</text>
<path d="M635 130 L665 130" stroke="#6b7684" stroke-width="1.5"/>

<rect x="670" y="90" width="70" height="80" rx="6" fill="#1f2937" stroke="#4b5563" stroke-width="1.5"/>
<text x="705" y="116" fill="#c9d1d9" font-size="11" font-weight="700" text-anchor="middle">Select</text>
<text x="705" y="134" fill="#c9d1d9" font-size="11" font-weight="700" text-anchor="middle">(SEL)</text>
<text x="705" y="154" fill="#8b98a5" font-size="8.5" text-anchor="middle">to column</text>

<rect x="90" y="210" width="580" height="90" rx="6" fill="#111820" stroke="#f0f6fc" stroke-width="1.5"/>
<text x="380" y="234" fill="#f0f6fc" font-size="12" font-weight="700" text-anchor="middle">Why the floating diffusion is a separate node from the photodiode</text>
<text x="380" y="254" fill="#8b98a5" font-size="10" text-anchor="middle">it lets the pixel reset and measure the SAME node twice — once at reset level,</text>
<text x="380" y="270" fill="#8b98a5" font-size="10" text-anchor="middle">once at reset+signal level — which is the entire mechanism correlated double</text>
<text x="380" y="286" fill="#8b98a5" font-size="10" text-anchor="middle">sampling depends on to cancel kTC noise, covered below</text>

<rect x="90" y="316" width="580" height="80" rx="6" fill="#111820" stroke="#30363d"/>
<text x="380" y="340" fill="#f0f6fc" font-size="11.5" font-weight="700" text-anchor="middle">Pinned photodiode (PPD): the component that made this whole chain practical</text>
<text x="380" y="358" fill="#8b98a5" font-size="10" text-anchor="middle">surface potential pinned by a dopant layer → eliminates surface recombination,</text>
<text x="380" y="374" fill="#8b98a5" font-size="10" text-anchor="middle">the dominant dark-current source in an unpinned photodiode design</text>

<rect x="90" y="408" width="580" height="56" rx="6" fill="#111820" stroke="#30363d"/>
<text x="380" y="432" fill="#f0f6fc" font-size="11" font-weight="700" text-anchor="middle">Full-well capacity: typically 3,000-10,000 electrons, set by pinning doping and design</text>
<text x="380" y="450" fill="#8b98a5" font-size="9.5" text-anchor="middle">the pixel's dynamic-range ceiling before charge spills over and clips</text>
</svg>

**Correlated double sampling (CDS) is the specific technique the floating-diffusion node exists to enable, and it cancels kTC noise by exploiting a property of thermal noise rather than by filtering it away.** Every time the reset transistor clears the floating diffusion, it leaves behind a small, random thermal noise voltage — kTC noise, named for its $\sqrt{k_BTC}$ dependence on temperature and node capacitance — that would otherwise be the dominant noise source at low signal levels. CDS samples that reset-level voltage once, then samples the signal-plus-reset voltage a second time immediately after charge transfer, and subtracts the two: because both samples were taken from the identical physical reset event on the identical node, the random reset noise component is nearly identical in both samples and cancels almost completely in the subtraction, leaving read noise dominated by the source follower and column circuits instead — typically 2-5 electrons RMS for a standard CMOS pixel, and below 2 electrons for specialized ultra-low-noise architectures.

| Noise stage | Without CDS | With CDS |
|---|---|---|
| Reset (kTC) noise | Dominant at low signal | Virtually eliminated by subtraction |
| Source follower noise | Present | Remains — now the dominant source |
| Column amplifier noise | Present | Remains, filtered by amplifier bandwidth |
| Typical read noise | Much higher, signal-dependent | 2-5 e⁻ RMS standard; <2 e⁻ specialized |

**Rolling shutter versus global shutter is the second major architectural decision in pixel design, and it is a direct trade between readout speed and motion fidelity rather than a simple quality tier.** A rolling shutter exposes and reads each row of the sensor sequentially, which keeps the pixel simple (fewer transistors, higher fill factor, around 85%) and supports very high frame rates, but means different rows capture their exposure at slightly different times — fast-moving objects show a characteristic skew or slant as a result. A global shutter instead exposes every row simultaneously and holds the result in an additional in-pixel storage node until sequential readout catches up, eliminating motion skew entirely at the cost of extra transistors per pixel that reduce fill factor to roughly 75% and add real design complexity.

<svg viewBox="0 0 760 420" xmlns="http://www.w3.org/2000/svg" font-family="-apple-system,Segoe UI,Roboto,sans-serif">
<rect x="0" y="0" width="760" height="420" fill="#0d1117"/>
<text x="380" y="32" fill="#e6edf3" font-size="20" font-weight="700" text-anchor="middle">Rolling Shutter vs. Global Shutter: Same Sensor, Different Exposure Timing</text>
<text x="380" y="53" fill="#8b98a5" font-size="12.5" text-anchor="middle">the trade is fill factor and complexity against motion fidelity</text>

<rect x="35" y="80" width="330" height="230" rx="6" fill="#132f4c" stroke="#58a6ff" stroke-width="1.5"/>
<text x="200" y="104" fill="#79c0ff" font-size="12.5" font-weight="700" text-anchor="middle">Rolling shutter</text>
<rect x="60" y="120" width="280" height="12" fill="#2d4a6b"/>
<rect x="60" y="136" width="280" height="12" fill="#355680"/>
<rect x="60" y="152" width="280" height="12" fill="#3d6194"/>
<rect x="60" y="168" width="280" height="12" fill="#456ba8"/>
<text x="200" y="196" fill="#9ecbff" font-size="9" text-anchor="middle">rows exposed/read sequentially,</text>
<text x="200" y="210" fill="#9ecbff" font-size="9" text-anchor="middle">each row at a slightly later time</text>
<path d="M220 230 L260 230 L300 260" stroke="#ff9d7a" stroke-width="2" fill="none"/>
<text x="200" y="246" fill="#ff9d7a" font-size="9" text-anchor="middle">fast motion → skew/slant artifact</text>
<text x="200" y="272" fill="#6ee7b7" font-size="10" font-weight="700" text-anchor="middle">fill factor ≈ 85% (simpler pixel)</text>
<text x="200" y="290" fill="#8b98a5" font-size="9.5" text-anchor="middle">best for: video, high frame rate</text>

<rect x="395" y="80" width="330" height="230" rx="6" fill="#5a3216" stroke="#ffa657" stroke-width="1.5"/>
<text x="560" y="104" fill="#ffa657" font-size="12.5" font-weight="700" text-anchor="middle">Global shutter</text>
<rect x="420" y="120" width="280" height="12" fill="#92400e"/>
<rect x="420" y="136" width="280" height="12" fill="#92400e"/>
<rect x="420" y="152" width="280" height="12" fill="#92400e"/>
<rect x="420" y="168" width="280" height="12" fill="#92400e"/>
<text x="560" y="196" fill="#ffd9a0" font-size="9" text-anchor="middle">all rows exposed simultaneously,</text>
<text x="560" y="210" fill="#ffd9a0" font-size="9" text-anchor="middle">held in storage node until read</text>
<text x="560" y="246" fill="#6ee7b7" font-size="9.5" font-weight="700" text-anchor="middle">no motion skew — uniform exposure</text>
<text x="560" y="272" fill="#ff9d7a" font-size="10" font-weight="700" text-anchor="middle">fill factor ≈ 75% (extra transistors)</text>
<text x="560" y="290" fill="#8b98a5" font-size="9.5" text-anchor="middle">best for: industrial, automotive, motion-critical</text>

<rect x="90" y="330" width="580" height="60" rx="6" fill="#111820" stroke="#f0f6fc" stroke-width="1.5"/>
<text x="380" y="354" fill="#f0f6fc" font-size="12" font-weight="700" text-anchor="middle">Not a quality tier — a deliberate trade matched to the application</text>
<text x="380" y="372" fill="#8b98a5" font-size="10" text-anchor="middle">consumer video favors rolling's speed and fill factor; machine vision favors global's fidelity</text>
</svg>

**Stacked back-side-illuminated (BSI) architecture is where modern sensor design resolves the remaining tension between pixel-level circuit complexity and light-collection efficiency, by physically separating the two onto different silicon dies.** A conventional front-side-illuminated sensor has its wiring and transistors sitting on top of the photodiode, partially shading it and limiting quantum efficiency; a BSI sensor flips the silicon so light hits the photodiode from the back, unobstructed by any front-side metal, which pushes quantum efficiency close to 100% across the visible spectrum. Stacking goes a step further: the pixel die (now back-illuminated) is bonded to a separate logic die beneath it that handles analog-to-digital conversion, compression, and signal processing, which lets each die be optimized independently — the pixel die for light collection, the logic die for processing density — rather than forcing one process to compromise for both jobs at once.

**Beyond these three core mechanisms, pixel design layers on a set of complementary techniques that extend dynamic range and resolution without touching the core CDS/shutter/BSI foundation:** HDR pixels integrate multiple exposure times simultaneously and blend the results through tone mapping to extend dynamic range beyond what a single exposure could capture; pixel binning combines multiple pixels into one output to trade resolution for sensitivity and a √N reduction in read noise; column-level and per-pixel ADC architectures trade conversion speed, power, and dynamic range against each other depending on whether the application needs very-high-speed imaging or low-power efficiency; and deep trench isolation between pixels reduces both optical and electrical crosstalk as pixel pitch keeps shrinking toward and below the diffraction limit of visible light, around 500 nm.

**Every one of these techniques, HDR blending, binning, ADC placement, trench isolation, exists to manage a scaling consequence of the same underlying physics this page opened with: shrinking pixel pitch (1-5 μm in production sensors today) directly reduces full-well capacity, raises relative dark current, and increases crosstalk, so resolution gains from smaller pixels are never free — they are continuously traded against the noise-cancellation and light-collection mechanisms, CDS, pinning, and BSI stacking, that make a small pixel usable at all.** Reading CMOS image sensor pixel architecture as one continuous engineering trade, resolution and frame rate pulling against noise and dynamic range, is what ties the 4T signal chain, the shutter choice, and the modern stacked-BSI endpoint into a single coherent design story rather than a list of unrelated features.

---

*Source: [ChipFoundryServices](https://www.chipfoundryservices.com/) — [Search this topic](https://www.chipfoundryservices.com/topic/cmos-image-sensor-pixel-architecture) — [Ask CFSGPT](https://www.chipfoundryservices.com/chat/)*
