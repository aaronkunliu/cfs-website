/* cfs_company_data.js — curated company dossiers for the CFS Company Application.
 * Live price/quote comes from finance.php (real-time). Profile fields are a curated
 * snapshot: contact/HQ + founders are stable facts; financials, keyMetrics and
 * revenueHistory reflect last reported / historical periods (see 'asOf') and should be
 * verified against the latest filing for exact current numbers. Read-only content. */
window.CFS_COMPANY = {
 "NVDA": {
  "legalName": "NVIDIA Corporation",
  "founded": "April 1993",
  "sector": "Semiconductors — GPUs & Accelerated Computing",
  "hq": "2788 San Tomas Expressway, Santa Clara, CA 95051, USA",
  "phone": "+1 408-486-2000",
  "website": "nvidia.com",
  "ir": "Investor Relations — investor.nvidia.com",
  "ceo": "Jensen Huang (co-founder, President & CEO)",
  "employees": "~36,000",
  "about": "The world leader in accelerated computing. NVIDIA invented the GPU in 1999 and today its data-center GPUs (Hopper, Blackwell) and the CUDA software platform are the engine of the global AI revolution — training and running virtually every large language model in production.",
  "founders": [
   {
    "name": "Jensen Huang (Jen-Hsun Huang)",
    "role": "Co-founder, President & CEO",
    "background": "Born in Taiwan, raised in the US. BSEE Oregon State, MSEE Stanford. Was a microprocessor designer at AMD and director at LSI Logic before founding NVIDIA at age 30. Has led the company for its entire 30+ year history.",
    "strength": "Relentless long-term vision and execution — bet the company on programmable GPUs and CUDA years before the AI market existed. Famous operator and culture-builder (\"our company is 30 days from going out of business\")."
   },
   {
    "name": "Chris Malachowsky",
    "role": "Co-founder, NVIDIA Fellow / SVP Engineering",
    "background": "Engineer with degrees from the University of Florida and Santa Clara. Senior Staff Engineer at Sun Microsystems (1987–1993) and earlier at Hewlett-Packard, specializing in VLSI and hardware engineering.",
    "strength": "Deep hardware/VLSI engineering and operational discipline — the builder who turned architecture into shippable, manufacturable silicon."
   },
   {
    "name": "Curtis Priem",
    "role": "Co-founder, former Chief Technical Officer",
    "background": "Graphics-chip architect. Previously at Company C and then Sun Microsystems, where he architected the GX graphics products — including the world's first single-chip GUI accelerator.",
    "strength": "Graphics architecture genius — defined NVIDIA's earliest chip architectures and the core idea of offloading graphics to a dedicated processor."
   }
  ],
  "products": [
   "Data-center GPUs (H100/H200 Hopper, B200/GB200 Blackwell)",
   "GeForce RTX gaming GPUs",
   "RTX / professional visualization (workstation)",
   "DGX & HGX AI systems, Grace CPU superchips",
   "Networking (Mellanox / NVLink / InfiniBand / Spectrum)",
   "Automotive DRIVE & Jetson robotics/edge"
  ],
  "services": [
   "CUDA parallel-computing platform & libraries",
   "NVIDIA AI Enterprise software suite",
   "DGX Cloud (AI-as-a-service)",
   "Omniverse simulation & digital-twin platform",
   "NIM microservices for enterprise AI inference"
  ],
  "advantages": [
   "CUDA software moat — 20 years of libraries and 5M+ developers locked to NVIDIA hardware",
   "Full-stack: chip + interconnect + systems + software",
   "~90% share of AI training accelerators",
   "Annual cadence lead over every rival"
  ],
  "firsts": {
   "product": "NV1 (1995) — a combined 2D/3D/audio PCI multimedia card using quadratic (NURBS) texture mapping.",
   "sixMonths": "Founded at a Denny's near San Jose with ~US$40,000; first named \"NVision\" (dropped after a toilet-paper maker held the name). Raised ~US$20M from Sequoia and others on the strength of the founders, not a product.",
   "businessPlan": "Build a dedicated 3D graphics accelerator for the emerging PC gaming market — offload 3D from the CPU to specialized silicon.",
   "firstRevenue": "Early revenue came from the NV1 and a Sega Saturn game port deal — but the product line failed commercially."
  },
  "milestones": [
   {
    "y": "1993",
    "e": "Founded by Huang, Malachowsky & Priem."
   },
   {
    "y": "1995",
    "e": "NV1 ships — commercial flop (bet on quadratic texturing; Microsoft's DirectX standardized on triangles)."
   },
   {
    "y": "1995",
    "e": "Sega's ~US$5M investment keeps NVIDIA alive through near-bankruptcy."
   },
   {
    "y": "1997",
    "e": "RIVA 128 — the breakout hit that saved the company."
   },
   {
    "y": "1999",
    "e": "IPO; GeForce 256 launched and marketed as the world's first \"GPU.\""
   },
   {
    "y": "2000",
    "e": "Wins Microsoft Xbox GPU contract; acquires 3dfx assets."
   },
   {
    "y": "2006",
    "e": "CUDA launched — turns the GPU into a general-purpose parallel computer."
   },
   {
    "y": "2012",
    "e": "AlexNet, trained on GeForce GPUs, ignites the deep-learning era."
   },
   {
    "y": "2020",
    "e": "Acquires Mellanox (US$7B) for data-center networking."
   },
   {
    "y": "2023-26",
    "e": "Generative-AI boom; Hopper then Blackwell; NVIDIA becomes one of the most valuable companies on earth."
   }
  ],
  "successes": [
   "CUDA — the single most important strategic bet; made NVIDIA the default AI compute platform.",
   "GeForce — dominant PC gaming franchise for 25 years.",
   "Data Center — grew from a side project to the majority of revenue and the backbone of AI.",
   "Surviving 1995-96 near-bankruptcy to become an industry titan."
  ],
  "failures": [
   "NV1 (1995) — wrong architectural bet, near-fatal.",
   "NV2 — cancelled before release after the Sega relationship strained.",
   "Early mobile (Tegra) never won large smartphone sockets; pivoted Tegra to automotive/Switch.",
   "Abandoned US$40B Arm acquisition (2022) blocked by regulators."
  ],
  "financials": {
   "asOf": "Q1 FY2027 (ended Apr 26, 2026) + FY2026",
   "revenue": "FY2026 revenue US$215.9B (up 65% YoY)",
   "lastQuarter": "Q1 FY2027: record revenue US$81.6B (+85% YoY); record Data Center revenue US$75.2B (+92% YoY). Data Center is now the vast majority of the business.",
   "netIncome": "Industry-leading net margins (~50%+)",
   "marketNote": "Among the most valuable public companies in the world."
  },
  "strategy": {
   "corp": "Own the full AI-computing stack — silicon, systems, networking and software — and ship a new architecture every year to stay a generation ahead. Expand from selling chips to selling AI infrastructure and software (AI Enterprise, DGX Cloud, NIM).",
   "marketing": "Developer-first: seed CUDA into every university and research lab so a generation of engineers builds on NVIDIA. Jensen's keynotes (GTC) function as industry-defining marketing events. Brand GeForce for consumers, NVIDIA AI for enterprise.",
   "intel": "Watch hyperscaler in-house silicon (Google TPU, Amazon Trainium, Microsoft Maia) and AMD MI-series as the main competitive threats; defend with the CUDA software moat and NVLink system-level integration. Supply/packaging (Foundry B CoWoS, HBM) is the key constraint.",
   "update": "Demand for Blackwell far exceeds supply; the company is scaling data-center GPU output, pushing into sovereign-AI and enterprise-AI markets, and building an annual product cadence (Hopper → Blackwell → Rubin)."
  },
  "aboutMore": "NVIDIA's data-center segment now dwarfs its original gaming business. The company sells not just chips but entire AI systems (DGX/HGX), networking (Mellanox/NVLink), and a software stack (CUDA, AI Enterprise, NIM) that locks developers into its ecosystem — a full-stack moat rivals struggle to replicate.",
  "leadership": [
   {
    "name": "Jensen Huang",
    "role": "President & CEO",
    "note": "Co-founder; has led NVIDIA for its entire history."
   },
   {
    "name": "Colette Kress",
    "role": "EVP & CFO",
    "note": "Finance chief through the AI-era revenue explosion."
   },
   {
    "name": "Chris Malachowsky",
    "role": "Co-founder, NVIDIA Fellow",
    "note": "Founding engineer; VLSI and hardware."
   }
  ],
  "acquisitions": [
   "Mellanox (2020, ~US$7B) — data-center networking",
   "Cumulus Networks (2020)",
   "3dfx assets (2000)",
   "PortNexus/Run:ai era AI-software tuck-ins",
   "Failed Arm bid (2020–2022, ~US$40B, blocked)"
  ],
  "risks": [
   "Customer concentration in a few hyperscalers",
   "Hyperscaler in-house silicon (TPU, Trainium, Maia)",
   "Export controls on China AI-chip sales",
   "Foundry B CoWoS / HBM supply constraints",
   "Cyclical risk if AI capex slows"
  ],
  "competitors": [
   "AMD (Instinct MI-series)",
   "Intel (Gaudi)",
   "Google TPU",
   "Amazon Trainium/Inferentia",
   "Broadcom/Marvell custom ASICs"
  ],
  "keyMetrics": {
   "marketCap": "~US$3T+ (world's most valuable tier)",
   "peRatio": "~40–50x (premium AI-growth multiple)",
   "dividend": "Token dividend (yield <0.1%)",
   "grossMargin": "~75% (data-center mix)",
   "netMargin": "~50%+",
   "rdSpend": "~US$12B+/yr",
   "cashDebt": "Large net cash position"
  },
  "revenueHistory": [
   {
    "y": "FY22",
    "v": 26914
   },
   {
    "y": "FY23",
    "v": 26974
   },
   {
    "y": "FY24",
    "v": 60922
   },
   {
    "y": "FY25",
    "v": 130497
   },
   {
    "y": "FY26",
    "v": 215900
   }
  ]
 },
 "TSM": {
  "legalName": "Foundry B",
  "founded": "1987",
  "sector": "Semiconductors — Pure-play Foundry",
  "hq": "No. 8, Li-Hsin Rd. 6, Hsinchu Science Park, Hsinchu 300-096, Taiwan",
  "phone": "+886-3-563-6688",
  "website": "n/a",
  "ir": "n/a",
  "ceo": "C. C. Wei (Chairman & CEO)",
  "employees": "~76,000",
  "about": "The world's largest and most advanced semiconductor foundry. Foundry B pioneered the pure-play foundry model — it builds chips designed by others (NVIDIA, Apple, AMD) and manufactures the leading-edge silicon that powers modern computing and AI.",
  "founders": [
   {
    "name": "Morris Chang (張忠謀)",
    "role": "Founder & former Chairman/CEO",
    "background": "Born in mainland China, educated at Harvard, MIT (BS/MS mechanical engineering) and a PhD from Stanford. Spent 25 years at Texas Instruments rising to Group VP, then led Taiwan's ITRI before founding Foundry B in 1987 at age 55 with Taiwan government and Philips backing.",
    "strength": "Invented the dedicated-foundry business model — a strategic insight that reshaped the entire semiconductor industry and made fabless chip companies possible."
   }
  ],
  "products": [
   "Leading-edge logic wafers (3nm, 5nm, 7nm nodes; 2nm ramping)",
   "Specialty & mature-node process technologies",
   "Advanced packaging (CoWoS, InFO, SoIC) — critical for AI GPUs/HBM",
   "Automotive, RF, and embedded process lines"
  ],
  "services": [
   "Pure-play wafer foundry (contract manufacturing)",
   "Open Innovation Platform (design ecosystem/IP)",
   "Advanced packaging & test",
   "Design enablement with EDA/IP partners"
  ],
  "advantages": [
   "Undisputed process-technology leadership (first to volume at each new node)",
   "Enormous scale and yield learning curve",
   "Trusted neutral foundry — does not compete with its customers' products",
   "Dominant CoWoS advanced-packaging capacity that AI chips depend on"
  ],
  "firsts": {
   "product": "First-generation CMOS logic wafers for fabless and IDM customers (late 1980s).",
   "sixMonths": "Launched 1987 as a joint venture between the Taiwan government, Philips and private investors — a radical idea when every chip company owned its own fabs.",
   "businessPlan": "Manufacture chips exclusively for others and never design competing products — become the trusted foundry for a new fabless industry.",
   "firstRevenue": "Early revenue from second-source and mature-node manufacturing for US and European chip firms."
  },
  "milestones": [
   {
    "y": "1987",
    "e": "Founded by Morris Chang; pure-play foundry model born."
   },
   {
    "y": "1994",
    "e": "Lists on the Taiwan Stock Exchange."
   },
   {
    "y": "1997",
    "e": "ADR listing on NYSE (ticker TSM)."
   },
   {
    "y": "2000s",
    "e": "Becomes the manufacturing partner of the fabless boom (NVIDIA, Qualcomm, Broadcom)."
   },
   {
    "y": "2017",
    "e": "Wins leadership at 10nm/7nm as rivals stumble."
   },
   {
    "y": "2020s",
    "e": "3nm ramp; builds fabs in Arizona, Japan and Germany; becomes the linchpin of the AI supply chain."
   }
  ],
  "successes": [
   "Created and dominates the foundry industry.",
   "Leading-edge process leadership over Intel and Samsung.",
   "CoWoS packaging capacity that gates the entire AI-GPU market.",
   "Deep, sticky partnerships with Apple and NVIDIA."
  ],
  "failures": [
   "Early struggles matching IDM quality before the yield flywheel kicked in.",
   "Geographic concentration in Taiwan = geopolitical risk (a persistent strategic vulnerability).",
   "Overseas fabs (Arizona) faced cost and labor delays."
  ],
  "financials": {
   "asOf": "FY2024 (verify latest quarter)",
   "revenue": "~US$90B (record; strong growth from AI/HPC demand)",
   "lastQuarter": "Record quarters driven by 3nm and AI accelerator/HPC demand; advanced nodes a rising share of revenue. Verify the latest monthly sales and quarterly report for current figures.",
   "netIncome": "Very high margins for a manufacturer (~40% net).",
   "marketNote": "Most valuable company in Asia; ~60%+ global foundry share."
  },
  "strategy": {
   "corp": "Stay one full process generation ahead, invest tens of billions per year in leading-edge capacity, and diversify manufacturing geographically (US, Japan, Germany) to de-risk while keeping R&D in Taiwan.",
   "marketing": "Sell trust and technology leadership to a small number of very large customers; the Open Innovation Platform locks in the design ecosystem so chips are architected for Foundry B nodes from day one.",
   "intel": "Monitor Intel Foundry and Samsung foundry as the only credible leading-edge rivals; the real constraints are advanced-packaging (CoWoS) capacity and HBM supply for AI. Geopolitics (US-China, Taiwan) is the top-level risk.",
   "update": "Aggressively expanding CoWoS and leading-edge capacity to meet AI demand; ramping 2nm and building out overseas fabs to satisfy customer and government supply-security demands."
  },
  "aboutMore": "Foundry B manufactures the most advanced chips on earth for fabless customers who own no fabs. Its process leadership (3nm in volume, 2nm ramping) and its CoWoS advanced-packaging capacity are the physical bottleneck that gates how many AI GPUs the whole industry can ship.",
  "leadership": [
   {
    "name": "C. C. Wei",
    "role": "Chairman & CEO",
    "note": "Succeeded Morris Chang; drives the leading-edge roadmap."
   },
   {
    "name": "Wendell Huang",
    "role": "SVP & CFO",
    "note": "Oversees the tens-of-billions annual capex program."
   }
  ],
  "acquisitions": [
   "Largely organic growth; minority stakes & JV fabs (Japan JASM, Arizona, Dresden)",
   "Acquired Wafertech (US) and small IP/design-enablement assets historically"
  ],
  "risks": [
   "Geopolitical concentration in Taiwan",
   "Enormous capex intensity",
   "Customer concentration (Apple, NVIDIA)",
   "CoWoS/HBM supply as an industry bottleneck",
   "Overseas-fab cost and labor challenges"
  ],
  "competitors": [
   "Samsung Foundry",
   "Intel Foundry Services",
   "GlobalFoundries (trailing nodes)",
   "UMC/SMIC (mature nodes)"
  ],
  "keyMetrics": {
   "marketCap": "~US$800B–1T (largest in Asia)",
   "peRatio": "~20–25x",
   "dividend": "~1.5–2% yield",
   "grossMargin": "~53–55%",
   "netMargin": "~40%",
   "rdSpend": "~US$6B+/yr",
   "cashDebt": "Strong net cash; heavy capex"
  },
  "revenueHistory": [
   {
    "y": "2021",
    "v": 56800
   },
   {
    "y": "2022",
    "v": 75900
   },
   {
    "y": "2023",
    "v": 69300
   },
   {
    "y": "2024",
    "v": 90000
   }
  ]
 },
 "MU": {
  "legalName": "Micron Technology, Inc.",
  "founded": "1978",
  "sector": "Semiconductors — Memory (DRAM & NAND)",
  "hq": "8000 South Federal Way, Boise, ID 83716, USA",
  "phone": "+1 208-368-4000",
  "website": "micron.com",
  "ir": "Investor Relations — investors.micron.com",
  "ceo": "Sanjay Mehrotra (President & CEO)",
  "employees": "~48,000",
  "about": "One of the world's three big memory makers (with Samsung and SK Hynix). Micron designs and manufactures DRAM and NAND flash — including the high-bandwidth memory (HBM) that sits beside AI GPUs and is now a fierce growth market.",
  "founders": [
   {
    "name": "Ward Parkinson",
    "role": "Co-founder, chief technologist",
    "background": "Semiconductor design engineer; co-founded Micron in 1978 in the basement of a Boise dental office with his twin brother Joe and colleagues.",
    "strength": "DRAM design engineering — drove Micron's early smaller/cheaper memory chips."
   },
   {
    "name": "Joe Parkinson",
    "role": "Co-founder & first CEO",
    "background": "Ward's twin brother; ran the business side and led Micron through its early growth and IPO.",
    "strength": "Business leadership and fundraising under intense Japanese competition."
   },
   {
    "name": "Dennis Wilson & Doug Pitman",
    "role": "Co-founders",
    "background": "Completed the four-person founding engineering team designing DRAM in 1978.",
    "strength": "Scrappy, capital-efficient chip design."
   },
   {
    "name": "J.R. Simplot (backer)",
    "role": "Early investor",
    "background": "The Idaho potato billionaire who funded the fledgling company — a legendary bootstrap story.",
    "strength": "Provided the patient capital that let a tiny Idaho startup take on the memory giants."
   }
  ],
  "products": [
   "DRAM (DDR5, LPDDR5, GDDR)",
   "High-Bandwidth Memory (HBM3E / HBM4) for AI accelerators",
   "NAND flash & SSDs",
   "Automotive, mobile and data-center memory modules"
  ],
  "services": [
   "Memory & storage supply for OEMs and hyperscalers",
   "Custom memory solutions",
   "Long-term supply agreements"
  ],
  "advantages": [
   "One of only three companies able to make leading-edge DRAM",
   "US-based memory maker (strategic/national-security value)",
   "Rising HBM position tied directly to the AI boom",
   "Vertically integrated design + manufacturing"
  ],
  "firsts": {
   "product": "64K DRAM chip (early 1980s) — smaller die than rivals, so cheaper to make.",
   "sixMonths": "Started 1978 as a design consultancy in a Boise basement before J.R. Simplot's money funded its own fab.",
   "businessPlan": "Design DRAM with the smallest possible die to undercut Japanese and US competitors on cost.",
   "firstRevenue": "Design-service fees, then revenue from its own 64K then 256K DRAM chips."
  },
  "milestones": [
   {
    "y": "1978",
    "e": "Founded in Boise, Idaho."
   },
   {
    "y": "1984",
    "e": "IPO."
   },
   {
    "y": "1990s-2000s",
    "e": "Survives brutal memory price wars; consolidates as rivals exit."
   },
   {
    "y": "2013",
    "e": "Acquires Elpida — a major DRAM scale-up."
   },
   {
    "y": "2024-26",
    "e": "HBM for AI becomes a strategic growth driver; sold-out HBM capacity."
   }
  ],
  "successes": [
   "Survived decades of commodity-memory shakeouts that killed most rivals.",
   "Became one of just three leading-edge DRAM makers.",
   "Entered HBM and rode the AI-memory upcycle.",
   "Kept advanced memory manufacturing on US soil."
  ],
  "failures": [
   "Deep, repeated losses during memory down-cycles (memory is famously cyclical).",
   "Late to HBM relative to SK Hynix, ceding early AI-memory lead.",
   "Historic exposure to boom-bust pricing hammered earnings."
  ],
  "financials": {
   "asOf": "FY2024 (ended Aug 2024) — verify latest quarter",
   "revenue": "~US$25B (recovering sharply from the 2023 memory trough)",
   "lastQuarter": "Returned to strong profitability as DRAM/HBM pricing recovered; HBM described as sold out well into the following year. Verify the latest quarterly release for current numbers.",
   "netIncome": "Swings widely with the memory cycle.",
   "marketNote": "~US$100B+ market cap; a pure-play on memory demand and AI."
  },
  "strategy": {
   "corp": "Ride the transition from commodity memory to high-value products (HBM, high-capacity DDR5) where AI creates scarcity, while managing the memory cycle with disciplined capex and US-government-supported fab expansion.",
   "marketing": "B2B relationship selling to hyperscalers and OEMs; position Micron as the trusted, secure US-based alternative in HBM and data-center memory.",
   "intel": "Compete head-to-head with SK Hynix and Samsung on HBM road-map and yield; the key battleground is HBM qualification into NVIDIA/AMD accelerators. Watch DRAM pricing and China memory (CXMT) as long-term threats.",
   "update": "HBM capacity sold out and being expanded aggressively; building new US fabs (Idaho, New York) with CHIPS Act support; memory pricing recovery lifting margins."
  },
  "aboutMore": "Micron is the only US-based maker of leading-edge DRAM and NAND, giving it strategic value beyond its financials. Its high-bandwidth memory (HBM3E/HBM4) sits beside AI GPUs, turning a historically brutal commodity business into a scarcity-driven growth story.",
  "leadership": [
   {
    "name": "Sanjay Mehrotra",
    "role": "President & CEO",
    "note": "Co-founded SanDisk; runs Micron through the AI-memory upcycle."
   },
   {
    "name": "Mark Murphy",
    "role": "EVP & CFO",
    "note": "Manages capital discipline across the memory cycle."
   }
  ],
  "acquisitions": [
   "Elpida Memory (2013) — major DRAM scale-up",
   "Numonyx (2010)",
   "Inotera (full control 2016)"
  ],
  "risks": [
   "Extreme memory-price cyclicality",
   "Late-to-HBM vs SK Hynix",
   "China market/regulatory exposure",
   "Capital-intensive fab buildouts",
   "Chinese memory entrants (CXMT) long-term"
  ],
  "competitors": [
   "Samsung (memory)",
   "SK Hynix",
   "Kioxia/Western Digital (NAND)",
   "CXMT (emerging)"
  ],
  "keyMetrics": {
   "marketCap": "~US$100–150B",
   "peRatio": "Volatile (swings with cycle)",
   "dividend": "~0.4% yield",
   "grossMargin": "Cyclical (negative in troughs, ~40%+ in peaks)",
   "netMargin": "Highly cyclical",
   "rdSpend": "~US$3B/yr",
   "cashDebt": "Moderate leverage; CHIPS Act support"
  },
  "revenueHistory": [
   {
    "y": "FY21",
    "v": 27705
   },
   {
    "y": "FY22",
    "v": 30758
   },
   {
    "y": "FY23",
    "v": 15540
   },
   {
    "y": "FY24",
    "v": 25110
   }
  ]
 },
 "AMD": {
  "legalName": "Advanced Micro Devices, Inc.",
  "founded": "1969",
  "sector": "Semiconductors — CPUs, GPUs & Accelerators",
  "hq": "2485 Augustine Drive, Santa Clara, CA 95054, USA",
  "phone": "+1 408-749-4000",
  "website": "amd.com",
  "ir": "Investor Relations — ir.amd.com",
  "ceo": "Dr. Lisa Su (Chair & CEO)",
  "employees": "~28,000",
  "about": "The chief challenger to Intel in CPUs and to NVIDIA in AI accelerators. AMD's Ryzen and EPYC processors and Instinct MI-series GPUs have turned a decades-long underdog into a serious data-center and AI competitor.",
  "founders": [
   {
    "name": "Jerry Sanders",
    "role": "Co-founder & long-time CEO",
    "background": "Charismatic marketing/sales executive who left Fairchild Semiconductor with seven colleagues to found AMD in 1969. Famous showman who ran AMD for 33 years.",
    "strength": "Sales, showmanship and sheer survival instinct — kept AMD alive as the scrappy second source to Intel."
   },
   {
    "name": "The \"Fairchild Eight\"",
    "role": "Co-founding team",
    "background": "Seven engineers and executives left Fairchild with Sanders to start AMD, initially as a second-source maker of logic chips.",
    "strength": "Deep semiconductor design and manufacturing pedigree from Fairchild."
   }
  ],
  "products": [
   "Ryzen desktop/laptop CPUs",
   "EPYC server CPUs",
   "Instinct MI300/MI350 AI & HPC accelerators",
   "Radeon gaming GPUs",
   "Adaptive/FPGA (Xilinx), embedded & semi-custom (game consoles)"
  ],
  "services": [
   "ROCm open GPU-compute software stack",
   "Data-center & HPC solutions",
   "Semi-custom silicon (PlayStation, Xbox)"
  ],
  "advantages": [
   "Chiplet architecture leadership — cost and yield edge over monolithic dies",
   "Only credible x86 alternative to Intel",
   "Rising MI-series challenge to NVIDIA in AI",
   "Xilinx acquisition broadened adaptive-compute portfolio"
  ],
  "firsts": {
   "product": "Am9300 (a 4-bit shift register) and second-source logic chips (1969-70).",
   "sixMonths": "Founded 1969 with difficulty raising money; Sanders reportedly closed the funding round minutes before a deadline. Started as a second-source maker of Fairchild/National parts.",
   "businessPlan": "Be a reliable second source of standard logic and, later, second-source Intel x86 processors — then out-innovate them.",
   "firstRevenue": "Second-source logic and memory chips for other companies' designs."
  },
  "milestones": [
   {
    "y": "1969",
    "e": "Founded by Jerry Sanders and the Fairchild group."
   },
   {
    "y": "1982",
    "e": "Signs deal to second-source Intel's x86 (basis of decades of rivalry & lawsuits)."
   },
   {
    "y": "1999-2003",
    "e": "Athlon and Opteron/AMD64 briefly beat Intel; AMD defines 64-bit x86."
   },
   {
    "y": "2006",
    "e": "Acquires ATI (GPUs) — later the Radeon line."
   },
   {
    "y": "2014",
    "e": "Lisa Su becomes CEO with AMD near collapse."
   },
   {
    "y": "2017",
    "e": "Zen/Ryzen & EPYC relaunch AMD as a leader."
   },
   {
    "y": "2022",
    "e": "Acquires Xilinx (US$49B) and Pensando."
   },
   {
    "y": "2023-26",
    "e": "Instinct MI300/MI350 ramp as the main AI-GPU alternative to NVIDIA."
   }
  ],
  "successes": [
   "AMD64 — its 64-bit x86 extension became the industry standard Intel had to adopt.",
   "Zen architecture / Ryzen & EPYC — reclaimed performance leadership.",
   "Lisa Su's turnaround from near-bankruptcy to trillion-dollar-class relevance.",
   "Console semi-custom wins (PlayStation, Xbox)."
  ],
  "failures": [
   "Bulldozer CPU architecture (2011) — a performance disaster that nearly sank the company.",
   "Chronic manufacturing struggles led it to spin off its fabs (GlobalFoundries, 2009).",
   "Years as a distant #2 with thin margins and heavy debt.",
   "GPU compute software (ROCm) still lags CUDA's ecosystem."
  ],
  "financials": {
   "asOf": "FY2024 — verify latest quarter",
   "revenue": "~US$25.8B (record data-center and client growth)",
   "lastQuarter": "Data-center segment (EPYC + Instinct) driving growth; MI-series AI GPU revenue ramping into the billions. Verify the latest quarterly report for current figures.",
   "netIncome": "Improving margins as data-center mix rises.",
   "marketNote": "Large-cap; valued as the primary AI-GPU challenger."
  },
  "strategy": {
   "corp": "Win the data center with a combined CPU + GPU + adaptive-compute (Xilinx) portfolio, use a chiplet cost advantage, and grow an open software alternative (ROCm) to NVIDIA's CUDA.",
   "marketing": "Position as the open, choice-friendly alternative in both x86 and AI; court hyperscalers who want a second AI-accelerator source; leverage Lisa Su's credibility with engineers and investors.",
   "intel": "Fight Intel in CPUs and NVIDIA in AI simultaneously; the decisive battleground is closing the software/ecosystem gap (ROCm vs CUDA) and securing HBM + Foundry B advanced-packaging supply.",
   "update": "Aggressively ramping Instinct MI-series AI accelerators with an annual cadence, expanding EPYC server share, and integrating Xilinx/Pensando for a full data-center stack."
  },
  "aboutMore": "Under Lisa Su, AMD went from near-bankruptcy to a genuine two-horse race with Intel in CPUs and the leading challenger to NVIDIA in AI accelerators. Its chiplet architecture and the Xilinx acquisition broadened it into a full data-center and adaptive-computing company.",
  "leadership": [
   {
    "name": "Dr. Lisa Su",
    "role": "Chair & CEO",
    "note": "Engineer who led AMD's turnaround via Zen and the data-center push."
   },
   {
    "name": "Jean Hu",
    "role": "EVP & CFO",
    "note": "Finance chief through the AI-accelerator ramp."
   },
   {
    "name": "Victor Peng",
    "role": "President (former Xilinx CEO)",
    "note": "Leads AI and adaptive-computing strategy."
   }
  ],
  "acquisitions": [
   "Xilinx (2022, ~US$49B) — FPGAs/adaptive computing",
   "Pensando (2022) — DPUs",
   "ATI (2006) — graphics",
   "ZT Systems (AI systems)"
  ],
  "risks": [
   "NVIDIA's CUDA software moat vs ROCm",
   "Dependence on Foundry B leading-edge capacity",
   "Intel resurgence in CPUs",
   "AI-accelerator execution & software gaps",
   "Cyclical PC/gaming demand"
  ],
  "competitors": [
   "NVIDIA (AI GPUs)",
   "Intel (CPUs, Gaudi)",
   "Arm-based server chips",
   "Hyperscaler custom silicon"
  ],
  "keyMetrics": {
   "marketCap": "~US$200–260B",
   "peRatio": "~30–45x",
   "dividend": "None",
   "grossMargin": "~50%",
   "netMargin": "~10–20%",
   "rdSpend": "~US$6B/yr",
   "cashDebt": "Net cash; low leverage"
  },
  "revenueHistory": [
   {
    "y": "2021",
    "v": 16434
   },
   {
    "y": "2022",
    "v": 23601
   },
   {
    "y": "2023",
    "v": 22680
   },
   {
    "y": "2024",
    "v": 25785
   }
  ]
 },
 "INTC": {
  "legalName": "Intel Corporation",
  "founded": "1968",
  "sector": "Semiconductors — CPUs, Foundry & Data Center",
  "hq": "2200 Mission College Blvd, Santa Clara, CA 95054, USA",
  "phone": "+1 408-765-8080",
  "website": "intel.com",
  "ir": "Investor Relations — intc.com",
  "ceo": "Lip-Bu Tan (CEO)",
  "employees": "~100,000+",
  "about": "The company that defined the microprocessor era and the x86 PC. Intel is now fighting a two-front battle: regaining process-technology leadership and standing up Intel Foundry to make chips for others, after ceding ground to Foundry B, AMD and NVIDIA.",
  "founders": [
   {
    "name": "Robert Noyce",
    "role": "Co-founder, first CEO",
    "background": "Co-inventor of the integrated circuit (the \"Mayor of Silicon Valley\"). Left Fairchild Semiconductor, which he co-founded, to start Intel in 1968.",
    "strength": "Visionary technologist and leader — co-invented the IC that the whole industry is built on."
   },
   {
    "name": "Gordon Moore",
    "role": "Co-founder, Chairman/CEO",
    "background": "Chemist and author of \"Moore's Law\" (1965). Co-founded Intel with Noyce after leaving Fairchild.",
    "strength": "Technology strategy and the predictive framework (Moore's Law) that guided the entire semiconductor roadmap."
   },
   {
    "name": "Andy Grove",
    "role": "Employee #3, later CEO",
    "background": "Hungarian-born engineer/manager who joined at founding and built Intel's operational culture; drove the pivot from memory to microprocessors.",
    "strength": "Ferociously disciplined operator and manager (\"Only the Paranoid Survive\") — arguably built Intel's execution machine."
   }
  ],
  "products": [
   "Core & Xeon x86 CPUs",
   "Intel Foundry (contract manufacturing services)",
   "Gaudi AI accelerators",
   "Arc GPUs, FPGAs (Altera), networking & edge"
  ],
  "services": [
   "Intel Foundry Services — process nodes & advanced packaging for external customers",
   "IDM 2.0 manufacturing",
   "Software & developer tools (oneAPI)"
  ],
  "advantages": [
   "Vast x86 installed base and enterprise relationships",
   "Only US-based leading-edge logic manufacturer at scale (strategic/CHIPS-Act value)",
   "Advanced packaging (Foveros, EMIB) know-how",
   "Deep IP and manufacturing footprint"
  ],
  "firsts": {
   "product": "Intel 3101 (1969, 64-bit SRAM) and the 4004 (1971) — the first commercial microprocessor.",
   "sixMonths": "Founded 1968 by Noyce & Moore with Arthur Rock's backing; started as a memory (SRAM/DRAM) company, not processors.",
   "businessPlan": "Build semiconductor memory to replace magnetic-core memory — the microprocessor came later, almost by accident.",
   "firstRevenue": "Bipolar and MOS memory chips (SRAM/DRAM) in 1969-70."
  },
  "milestones": [
   {
    "y": "1968",
    "e": "Founded by Noyce & Moore."
   },
   {
    "y": "1971",
    "e": "Ships the 4004 — the first commercial microprocessor."
   },
   {
    "y": "1981",
    "e": "Company C PC picks the Intel 8088 — birth of the x86 empire."
   },
   {
    "y": "1985",
    "e": "Exits memory; bets the company on microprocessors (Grove's pivot)."
   },
   {
    "y": "1993-2000s",
    "e": "Pentium era; \"Intel Inside\" dominance."
   },
   {
    "y": "2021",
    "e": "IDM 2.0 strategy; launches Intel Foundry Services."
   },
   {
    "y": "2023-26",
    "e": "Restructuring, foundry build-out, and an 18A process push to regain leadership."
   }
  ],
  "successes": [
   "The microprocessor (4004) and x86 — the foundation of modern computing.",
   "The memory-to-microprocessor pivot — a textbook strategic turnaround.",
   "\"Intel Inside\" — one of the most successful B2B marketing campaigns ever.",
   "Decades of PC/server CPU dominance."
  ],
  "failures": [
   "Missed mobile — turned down the original iPhone chip; ceded mobile to Arm.",
   "Fell behind Foundry B at 10nm/7nm after years of manufacturing delays.",
   "Lost server share to AMD's EPYC.",
   "Late and weak in AI accelerators vs NVIDIA; costly foundry ramp and deep recent losses."
  ],
  "financials": {
   "asOf": "FY2024 — verify latest quarter",
   "revenue": "~US$53B (down; heavy foundry investment and losses)",
   "lastQuarter": "Under restructuring, with big capital spending on new fabs and foundry losses weighing on profit; cost cuts and headcount reductions underway. Verify the latest quarterly report for current figures.",
   "netIncome": "Pressured / loss-making during the foundry build-out.",
   "marketNote": "Value/turnaround story tied to Intel Foundry and the 18A node."
  },
  "strategy": {
   "corp": "IDM 2.0 — keep designing chips while opening the fabs to outside customers (Intel Foundry), regain process leadership with the 18A node, and use US/EU government support to re-shore leading-edge manufacturing.",
   "marketing": "Rebuild trust with foundry customers and reassert x86 relevance in AI PCs and the data center; lean on \"made in America\" leading-edge manufacturing as a differentiator.",
   "intel": "Catch Foundry B on process technology and win external foundry customers while defending CPU share against AMD and Arm; AI accelerator strategy (Gaudi) must close the gap to NVIDIA. Execution and capital discipline are the watch-items.",
   "update": "Executing a major restructuring — cutting costs, spinning up Intel Foundry as a separate operation, and racing to ramp 18A to prove it can compete at the leading edge again."
  },
  "aboutMore": "The company that defined the PC era is now fighting a two-front war: rebuilding manufacturing leadership it lost to Foundry B while standing up a contract foundry (Intel Foundry Services) to make chips for others. It is one of the most consequential turnarounds in tech.",
  "leadership": [
   {
    "name": "Intel CEO (verify current)",
    "role": "CEO",
    "note": "Leadership has changed recently; verify the current CEO before quoting."
   },
   {
    "name": "David Zinsner",
    "role": "EVP & CFO",
    "note": "Co-steward of the IDM 2.0 / foundry strategy financials."
   }
  ],
  "acquisitions": [
   "Altera (2015, ~US$16.7B)",
   "Mobileye (2017, ~US$15B)",
   "Habana Labs (2019) — AI",
   "Tower Semiconductor bid (terminated 2023)"
  ],
  "risks": [
   "Manufacturing/process catch-up vs Foundry B",
   "Massive capex to build foundry",
   "Lost server share to AMD/Arm",
   "Late to merchant AI accelerators",
   "Execution risk on 18A node"
  ],
  "competitors": [
   "Foundry B & Samsung (foundry)",
   "AMD (CPUs)",
   "NVIDIA (AI)",
   "Arm ecosystem"
  ],
  "keyMetrics": {
   "marketCap": "~US$90–150B (volatile)",
   "peRatio": "Distorted by restructuring",
   "dividend": "Cut sharply during turnaround",
   "grossMargin": "~35–45% (pressured)",
   "netMargin": "Thin/negative in transition",
   "rdSpend": "~US$16B/yr",
   "cashDebt": "Elevated debt from fab buildout; CHIPS Act support"
  },
  "revenueHistory": [
   {
    "y": "2021",
    "v": 79024
   },
   {
    "y": "2022",
    "v": 63054
   },
   {
    "y": "2023",
    "v": 54228
   },
   {
    "y": "2024",
    "v": 53100
   }
  ]
 },
 "AAPL": {
  "legalName": "Apple Inc.",
  "founded": "April 1, 1976",
  "sector": "Consumer Electronics & Services",
  "hq": "One Apple Park Way, Cupertino, CA 95014, USA",
  "phone": "+1 408-996-1010",
  "website": "apple.com",
  "ir": "investor_relations@apple.com",
  "ceo": "Tim Cook (CEO)",
  "employees": "~164,000",
  "about": "The world's most valuable consumer-technology company. Apple designs the iPhone, Mac, iPad, Apple Watch and its own Apple Silicon chips, wrapped in a high-margin services business and one of the strongest brands ever built.",
  "founders": [
   {
    "name": "Steve Jobs",
    "role": "Co-founder, former CEO",
    "background": "Product visionary and marketer. Co-founded Apple at 21, was ousted in 1985, returned in 1997 and led the iMac/iPod/iPhone renaissance until 2011.",
    "strength": "Product taste, storytelling and an obsessive focus on the user experience — defined modern consumer tech."
   },
   {
    "name": "Steve Wozniak",
    "role": "Co-founder, engineer",
    "background": "The engineering genius who single-handedly designed the Apple I and Apple II computers.",
    "strength": "Brilliant, elegant hardware engineering — built the products that launched the personal-computer era."
   },
   {
    "name": "Ronald Wayne",
    "role": "Co-founder (briefly)",
    "background": "The third co-founder who drew the first logo and wrote the partnership agreement, then sold his 10% stake for US$800 twelve days later.",
    "strength": "Administrative/documentation role in the earliest days."
   }
  ],
  "products": [
   "iPhone",
   "Mac (Apple Silicon M-series)",
   "iPad",
   "Apple Watch",
   "AirPods & accessories",
   "Apple Silicon chips (in-house SoCs)"
  ],
  "services": [
   "App Store",
   "iCloud",
   "Apple Music, TV+, Arcade",
   "Apple Pay / financial services",
   "AppleCare & subscriptions"
  ],
  "advantages": [
   "Unmatched brand and ecosystem lock-in",
   "Vertical integration of silicon + hardware + software",
   "Enormous, loyal high-income customer base",
   "Fast-growing high-margin services revenue"
  ],
  "firsts": {
   "product": "Apple I (1976) — a hand-built circuit board sold to hobbyists for US$666.66.",
   "sixMonths": "Founded in the Jobs family garage; funded partly by Jobs selling his VW van and Wozniak his calculator. First order: 50 Apple I boards for the Byte Shop.",
   "businessPlan": "Sell easy-to-use personal computers to individuals — starting with hobbyists, then the mainstream.",
   "firstRevenue": "The Apple I board sales (1976), then the breakthrough Apple II (1977)."
  },
  "milestones": [
   {
    "y": "1976",
    "e": "Founded by Jobs, Wozniak & Wayne."
   },
   {
    "y": "1977",
    "e": "Apple II — a mass-market hit."
   },
   {
    "y": "1984",
    "e": "Macintosh introduces the GUI to the masses."
   },
   {
    "y": "1997",
    "e": "Jobs returns; Apple near bankruptcy is rescued (incl. a Microsoft investment)."
   },
   {
    "y": "2001",
    "e": "iPod + iTunes."
   },
   {
    "y": "2007",
    "e": "iPhone redefines the phone and the company."
   },
   {
    "y": "2020",
    "e": "Apple Silicon (M1) — Macs move to in-house Arm chips."
   },
   {
    "y": "2023-26",
    "e": "Services growth; on-device AI (Apple Intelligence); Vision Pro."
   }
  ],
  "successes": [
   "iPhone — one of the most profitable products in history.",
   "The 1997-2011 turnaround from near-bankruptcy to most valuable company.",
   "Apple Silicon — leaving Intel for its own class-leading chips.",
   "Services — a recurring, high-margin second engine."
  ],
  "failures": [
   "Apple Lisa (1983) and the Newton PDA (1993) — expensive flops.",
   "Jobs's 1985 ouster and the 1990s decline.",
   "Maps launch (2012) debacle.",
   "AirPower charging mat cancelled; Apple Car project wound down."
  ],
  "financials": {
   "asOf": "FY2024 (ended Sep 2024) — verify latest quarter",
   "revenue": "~US$391B",
   "lastQuarter": "iPhone remains the core, with record Services revenue and industry-leading margins; capital returns (buybacks/dividends) are huge. Verify the latest quarterly release for current figures.",
   "netIncome": "~US$94B (FY2024).",
   "marketNote": "Among the most valuable companies in the world."
  },
  "strategy": {
   "corp": "Grow the installed base of premium devices, then monetize it with high-margin services; control the core technology (silicon, OS) end-to-end and layer on privacy and on-device AI as differentiators.",
   "marketing": "Premium, emotional, product-led brand marketing; simplicity and status. Tight retail experience (Apple Stores) and ecosystem messaging that makes switching away painful.",
   "intel": "Watch Android/Samsung and Chinese OEMs (Huawei) in phones, and regulatory pressure on the App Store; the strategic race now is on-device generative AI and wearables/spatial computing.",
   "update": "Rolling out Apple Intelligence (on-device + private-cloud AI) across the lineup, pushing Services growth, and defending App Store economics against global regulators."
  },
  "aboutMore": "The most valuable consumer-technology company in the world, Apple pairs premium hardware (iPhone, Mac, Watch) with a fast-growing, high-margin Services business (App Store, iCloud, Apple Pay). Its in-house Apple Silicon (M-series, A-series) made it a major chip designer in its own right.",
  "leadership": [
   {
    "name": "Tim Cook",
    "role": "CEO",
    "note": "Operations master who scaled Apple's supply chain and Services."
   },
   {
    "name": "Luca Maestri / CFO (verify current)",
    "role": "CFO",
    "note": "CFO transition underway; verify the current CFO."
   },
   {
    "name": "Johny Srouji",
    "role": "SVP, Hardware Technologies",
    "note": "Leads Apple Silicon chip design."
   }
  ],
  "acquisitions": [
   "Beats (2014, ~US$3B)",
   "Intel smartphone-modem unit (2019)",
   "Shazam (2018)",
   "NextVR, Dark Sky, and many AI/ML tuck-ins"
  ],
  "risks": [
   "iPhone revenue concentration",
   "China manufacturing & demand exposure",
   "App Store antitrust/regulatory pressure",
   "AI perceived as lagging peers",
   "Hardware upgrade-cycle maturity"
  ],
  "competitors": [
   "Samsung (phones)",
   "Google (Android/Pixel)",
   "Microsoft (PCs)",
   "Chinese OEMs (Huawei, Xiaomi)"
  ],
  "keyMetrics": {
   "marketCap": "~US$3T (top tier)",
   "peRatio": "~28–35x",
   "dividend": "~0.5% yield + big buybacks",
   "grossMargin": "~46% (Services >70%)",
   "netMargin": "~25%",
   "rdSpend": "~US$30B/yr",
   "cashDebt": "Huge cash; returns capital aggressively"
  },
  "revenueHistory": [
   {
    "y": "FY21",
    "v": 365817
   },
   {
    "y": "FY22",
    "v": 394328
   },
   {
    "y": "FY23",
    "v": 383285
   },
   {
    "y": "FY24",
    "v": 391035
   }
  ]
 },
 "GOOG": {
  "legalName": "Alphabet Inc. (Google)",
  "founded": "September 1998",
  "sector": "Internet — Search, Cloud, AI & Advertising",
  "hq": "1600 Amphitheatre Parkway, Mountain View, CA 94043, USA",
  "phone": "+1 650-253-0000",
  "website": "abc.xyz",
  "ir": "Investor Relations — abc.xyz/investor",
  "ceo": "Sundar Pichai (CEO)",
  "employees": "~180,000",
  "about": "The parent of Google — the world's dominant search engine and digital-ad platform, plus YouTube, Android, Google Cloud, and DeepMind, one of the leading AI research labs building the Gemini models.",
  "founders": [
   {
    "name": "Larry Page",
    "role": "Co-founder, former CEO of Alphabet",
    "background": "Computer scientist; as a Stanford PhD student co-created the PageRank algorithm that ranked web pages by links.",
    "strength": "Deep technical vision and moonshot ambition — pushed Google into AI, self-driving cars and beyond."
   },
   {
    "name": "Sergey Brin",
    "role": "Co-founder",
    "background": "Mathematician and computer scientist; met Page at Stanford and co-built the original search engine.",
    "strength": "Algorithms, data-mining and research direction; returned to help lead AI efforts."
   }
  ],
  "products": [
   "Google Search",
   "YouTube",
   "Android & Chrome",
   "Google Cloud (GCP)",
   "Pixel devices & Tensor chips",
   "Gemini AI models, Waymo (self-driving)"
  ],
  "services": [
   "Search & display advertising",
   "Google Cloud infrastructure & AI services",
   "Google Workspace",
   "Play Store",
   "YouTube subscriptions & ads"
  ],
  "advantages": [
   "Dominant search + the data flywheel behind it",
   "YouTube's unmatched video scale",
   "World-class AI research (DeepMind) and custom TPU silicon",
   "Android's global mobile reach"
  ],
  "firsts": {
   "product": "The Google search engine (1998), originally \"BackRub\" as a Stanford research project.",
   "sixMonths": "Incorporated in a Menlo Park garage rented from Susan Wojcicki after a US$100,000 check from Andy Bechtolsheim (written before the company even existed).",
   "businessPlan": "Organize the world's information and make it universally accessible — monetization (AdWords) came a few years later.",
   "firstRevenue": "Search-licensing deals, then the AdWords auction model (2000) that became a money machine."
  },
  "milestones": [
   {
    "y": "1998",
    "e": "Founded by Page & Brin."
   },
   {
    "y": "2000",
    "e": "AdWords launches — the advertising engine."
   },
   {
    "y": "2004",
    "e": "IPO; Gmail launches."
   },
   {
    "y": "2006",
    "e": "Acquires YouTube."
   },
   {
    "y": "2008",
    "e": "Android & Chrome launch."
   },
   {
    "y": "2015",
    "e": "Reorganizes as Alphabet."
   },
   {
    "y": "2023-26",
    "e": "Gemini AI models; AI integrated across Search and Cloud."
   }
  ],
  "successes": [
   "Search + AdWords — one of the great business models in history.",
   "YouTube and Android — two more billion-user platforms.",
   "DeepMind/Gemini and TPUs — leading-edge AI research and silicon.",
   "Google Cloud reaching profitability and scale."
  ],
  "failures": [
   "Google+ social network — a costly flop against Facebook.",
   "Google Glass — a famous consumer misfire.",
   "Stadia game streaming — shut down.",
   "Slow initial public response to ChatGPT dented its AI-leader image."
  ],
  "financials": {
   "asOf": "FY2024 — verify latest quarter",
   "revenue": "~US$350B",
   "lastQuarter": "Search and YouTube ads plus fast-growing, now-profitable Google Cloud; heavy AI capex. Verify the latest quarterly release for current figures.",
   "netIncome": "~US$100B (FY2024).",
   "marketNote": "Mega-cap; among the most valuable companies globally."
  },
  "strategy": {
   "corp": "Be AI-first across every product — infuse Gemini into Search, Workspace and Cloud — while defending the advertising core and scaling Cloud as the second growth engine. Fund long-term \"Other Bets\" (Waymo).",
   "marketing": "Mostly product-led and free-to-use to maximize reach, monetized via advertising; enterprise go-to-market for Cloud and Workspace.",
   "intel": "Defend Search against generative-AI disruption (OpenAI/Microsoft) and antitrust pressure; compete with AWS/Azure in cloud and with NVIDIA-based rivals using in-house TPUs.",
   "update": "Embedding Gemini and AI Overviews across Search and products, scaling TPU-powered AI infrastructure, and growing Cloud margins while navigating major antitrust rulings."
  },
  "aboutMore": "Alphabet is Google plus its 'Other Bets.' Search and YouTube advertising fund the empire, Google Cloud has turned profitable, and DeepMind/Gemini put Alphabet at the center of the AI race — where it must defend Search against AI-native challengers.",
  "leadership": [
   {
    "name": "Sundar Pichai",
    "role": "CEO of Alphabet & Google",
    "note": "Leads AI-first strategy across Search, Cloud, DeepMind."
   },
   {
    "name": "Anat Ashkenazi",
    "role": "CFO (verify current)",
    "note": "Oversees capital discipline and AI capex; verify current CFO."
   },
   {
    "name": "Demis Hassabis",
    "role": "CEO, Google DeepMind",
    "note": "Leads Gemini and frontier AI research."
   }
  ],
  "acquisitions": [
   "YouTube (2006)",
   "Android (2005)",
   "DoubleClick (2008)",
   "Motorola Mobility (2012, later sold)",
   "Fitbit (2021)",
   "Mandiant (2022, cybersecurity)"
  ],
  "risks": [
   "Antitrust cases (Search, ad-tech)",
   "AI disruption to the Search business model",
   "Heavy AI capex",
   "Ad-revenue cyclicality",
   "Regulatory pressure in EU"
  ],
  "competitors": [
   "Microsoft/OpenAI",
   "Meta (ads)",
   "Amazon (ads/cloud)",
   "Apple (privacy/ecosystem)",
   "TikTok (attention)"
  ],
  "keyMetrics": {
   "marketCap": "~US$2T",
   "peRatio": "~22–28x",
   "dividend": "Recently initiated small dividend",
   "grossMargin": "~57%",
   "netMargin": "~25%+",
   "rdSpend": "~US$45B/yr",
   "cashDebt": "Large net cash"
  },
  "revenueHistory": [
   {
    "y": "2021",
    "v": 257637
   },
   {
    "y": "2022",
    "v": 282836
   },
   {
    "y": "2023",
    "v": 307394
   },
   {
    "y": "2024",
    "v": 350018
   }
  ]
 },
 "AMZN": {
  "legalName": "Amazon.com, Inc.",
  "founded": "July 1994",
  "sector": "E-commerce, Cloud (AWS) & Advertising",
  "hq": "410 Terry Avenue North, Seattle, WA 98109, USA",
  "phone": "+1 206-266-1000",
  "website": "amazon.com",
  "ir": "Investor Relations — ir.aboutamazon.com",
  "ceo": "Andy Jassy (President & CEO)",
  "employees": "~1,550,000",
  "about": "The world's largest e-commerce and cloud company. Amazon Web Services (AWS) is the leading cloud platform and Amazon's profit engine, while its retail, logistics, advertising and devices businesses reach a vast global customer base.",
  "founders": [
   {
    "name": "Jeff Bezos",
    "role": "Founder & Executive Chairman",
    "background": "Former Wall Street hedge-fund SVP (D.E. Shaw) who quit to sell books online in 1994, driving cross-country to start Amazon in a Seattle garage.",
    "strength": "Long-term customer-obsessed thinking, willingness to lose money for years to build scale, and relentless invention (\"Day 1\" mentality)."
   }
  ],
  "products": [
   "Amazon.com marketplace",
   "Echo/Alexa & Kindle devices",
   "Prime membership",
   "Fire TV / tablets"
  ],
  "services": [
   "Amazon Web Services (AWS) — cloud infrastructure & AI",
   "Advertising",
   "Prime Video & subscriptions",
   "Fulfillment/logistics (FBA)",
   "Trainium/Inferentia AI chips"
  ],
  "advantages": [
   "AWS scale and profitability funding the whole company",
   "Unrivaled logistics and fulfillment network",
   "Prime ecosystem lock-in",
   "Custom AI silicon (Trainium/Inferentia) reducing NVIDIA dependence"
  ],
  "firsts": {
   "product": "Online bookstore — the first book sold in July 1995 (\"Fluid Concepts and Creative Analogies\").",
   "sixMonths": "Started in a garage as \"Cadabra,\" renamed Amazon (biggest river) for the biggest selection; famously frugal (desks made from doors).",
   "businessPlan": "Sell books online with limitless selection, then expand into \"everything\" — reinvest every dollar into growth.",
   "firstRevenue": "Book sales in 1995; grew to music, electronics and the \"everything store.\""
  },
  "milestones": [
   {
    "y": "1994",
    "e": "Founded by Jeff Bezos."
   },
   {
    "y": "1997",
    "e": "IPO."
   },
   {
    "y": "2000s",
    "e": "Expands to the \"everything store\"; launches Marketplace and Prime (2005)."
   },
   {
    "y": "2006",
    "e": "Launches AWS — inventing modern cloud computing."
   },
   {
    "y": "2014",
    "e": "Echo/Alexa."
   },
   {
    "y": "2017",
    "e": "Acquires Whole Foods."
   },
   {
    "y": "2023-26",
    "e": "AWS AI push (Bedrock, Trainium); advertising becomes a major profit source."
   }
  ],
  "successes": [
   "AWS — created the cloud industry and became Amazon's profit engine.",
   "Prime — one of the stickiest subscription programs in the world.",
   "Building the world's most capable logistics network.",
   "Advertising — a high-margin business grown from scratch."
  ],
  "failures": [
   "Fire Phone (2014) — a ~US$170M write-down flop.",
   "Early international missteps (China retail retreat).",
   "Regulatory/antitrust and labor scrutiny.",
   "Numerous shuttered experiments (Amazon Restaurants, Dash buttons)."
  ],
  "financials": {
   "asOf": "FY2024 — verify latest quarter",
   "revenue": "~US$638B",
   "lastQuarter": "AWS and advertising drive the bulk of operating profit; retail margins improving on logistics efficiency. Verify the latest quarterly release for current figures.",
   "netIncome": "~US$59B (FY2024).",
   "marketNote": "Mega-cap; valuation heavily tied to AWS growth."
  },
  "strategy": {
   "corp": "Reinvest retail cash into higher-margin engines — AWS, advertising and devices — while relentlessly lowering cost-to-serve in logistics; build custom AI silicon and a full AI cloud stack (Bedrock).",
   "marketing": "Customer obsession and Prime as the flywheel; low prices, selection and convenience. AWS uses enterprise/developer go-to-market; advertising monetizes shopping intent.",
   "intel": "Compete with Microsoft Azure and Google Cloud (where AI is reshuffling share) and with Walmart in retail; the AI battleground is Bedrock + Trainium vs NVIDIA-based clouds.",
   "update": "Scaling generative-AI services on AWS (Bedrock, Trainium2), expanding same-day logistics, and growing the advertising business while controlling costs."
  },
  "aboutMore": "Amazon is two businesses in one: a global e-commerce and logistics machine, and AWS — the cloud unit that generates most of the company's operating profit and is now a battleground for AI infrastructure (Trainium/Inferentia chips, Bedrock).",
  "leadership": [
   {
    "name": "Andy Jassy",
    "role": "President & CEO",
    "note": "Built AWS before succeeding Bezos as CEO."
   },
   {
    "name": "Brian Olsavsky",
    "role": "SVP & CFO",
    "note": "Finance chief across retail + AWS."
   },
   {
    "name": "Matt Garman",
    "role": "CEO, AWS",
    "note": "Leads the cloud and AI-infrastructure push."
   }
  ],
  "acquisitions": [
   "Whole Foods (2017, ~US$13.7B)",
   "MGM (2022, ~US$8.5B)",
   "Zappos (2009)",
   "Ring (2018)",
   "One Medical (2023)",
   "iRobot bid (terminated)"
  ],
  "risks": [
   "Thin retail margins",
   "Antitrust/regulatory scrutiny",
   "AWS growth vs Azure/Google Cloud",
   "Heavy AI capex",
   "Labor and logistics cost pressure"
  ],
  "competitors": [
   "Microsoft Azure & Google Cloud (AWS)",
   "Walmart/Shopify (retail)",
   "Meta/Google (ads)",
   "Netflix/Disney (streaming)"
  ],
  "keyMetrics": {
   "marketCap": "~US$2T",
   "peRatio": "~35–45x",
   "dividend": "None",
   "grossMargin": "~48% (blended)",
   "netMargin": "~5–8% (AWS-driven profit)",
   "rdSpend": "~US$85B 'technology & infrastructure'",
   "cashDebt": "Strong cash; heavy investment"
  },
  "revenueHistory": [
   {
    "y": "2021",
    "v": 469822
   },
   {
    "y": "2022",
    "v": 513983
   },
   {
    "y": "2023",
    "v": 574785
   },
   {
    "y": "2024",
    "v": 638000
   }
  ]
 },
 "MSFT": {
  "legalName": "Microsoft Corporation",
  "founded": "April 1975",
  "sector": "Software, Cloud (Azure) & AI",
  "hq": "One Microsoft Way, Redmond, WA 98052, USA",
  "phone": "+1 425-882-8080",
  "website": "microsoft.com",
  "ir": "Investor Relations — microsoft.com/investor",
  "ceo": "Satya Nadella (Chairman & CEO)",
  "employees": "~228,000",
  "about": "The world's largest software company and a leader of the AI era. Microsoft's Azure cloud, Windows, Office/Microsoft 365, and its deep OpenAI partnership (Copilot everywhere) make it one of the most valuable companies on earth.",
  "founders": [
   {
    "name": "Bill Gates",
    "role": "Co-founder, former CEO/Chairman",
    "background": "Harvard dropout who co-founded Microsoft in 1975 to put \"a computer on every desk.\" Built the software licensing model (MS-DOS, Windows) that dominated the PC era.",
    "strength": "Software strategy, ruthless business acumen and platform thinking — turned software into the highest-margin business in tech."
   },
   {
    "name": "Paul Allen",
    "role": "Co-founder",
    "background": "Gates's childhood friend; convinced him to start the company after seeing the Altair 8800. Named the company and drove early technical work before leaving in 1983.",
    "strength": "Technical vision and the spark that started it — spotted the microcomputer opportunity first."
   }
  ],
  "products": [
   "Windows",
   "Microsoft 365 / Office",
   "Surface devices",
   "Xbox & gaming (Activision Blizzard)",
   "GitHub, LinkedIn"
  ],
  "services": [
   "Azure cloud infrastructure & AI",
   "Microsoft 365 Copilot",
   "Dynamics 365",
   "GitHub / developer tools",
   "Security & identity services"
  ],
  "advantages": [
   "Deep enterprise lock-in across OS, productivity and cloud",
   "Azure + OpenAI partnership at the front of enterprise AI",
   "Recurring subscription/cloud revenue at massive scale",
   "Distribution: Copilot bundled into tools billions already use"
  ],
  "firsts": {
   "product": "Altair BASIC (1975) — a BASIC interpreter for the Altair 8800.",
   "sixMonths": "Founded in Albuquerque, New Mexico near MITS (maker of the Altair); relocated to the Seattle area in 1979.",
   "businessPlan": "Sell software (programming languages, then operating systems) for microcomputers — license, don't give away.",
   "firstRevenue": "Licensing Altair BASIC and other language interpreters; the fortune came from licensing MS-DOS to Company C (1981) while keeping the rights."
  },
  "milestones": [
   {
    "y": "1975",
    "e": "Founded by Gates & Allen."
   },
   {
    "y": "1981",
    "e": "Company C PC ships with MS-DOS — Microsoft keeps the licensing rights."
   },
   {
    "y": "1985-95",
    "e": "Windows; Office; PC-software dominance."
   },
   {
    "y": "1986",
    "e": "IPO."
   },
   {
    "y": "2014",
    "e": "Satya Nadella becomes CEO; \"cloud-first\" pivot to Azure."
   },
   {
    "y": "2019-23",
    "e": "Multibillion-dollar OpenAI investment."
   },
   {
    "y": "2023-26",
    "e": "Copilot AI across Azure, Windows and Office; closes Activision Blizzard deal."
   }
  ],
  "successes": [
   "MS-DOS/Windows + Office — the software backbone of the PC era.",
   "Nadella's cloud pivot — Azure turned Microsoft into a growth company again.",
   "OpenAI partnership — pole position in enterprise generative AI.",
   "Recurring subscription model (Microsoft 365)."
  ],
  "failures": [
   "Windows Mobile / Nokia (~US$7.6B write-off) — total loss of the phone market.",
   "Windows Vista and Windows 8 — poorly received releases.",
   "Zune, Bing search share, and early internet missteps.",
   "Antitrust battles of the late 1990s/2000s."
  ],
  "financials": {
   "asOf": "FY2024 (ended Jun 2024) — verify latest quarter",
   "revenue": "~US$245B",
   "lastQuarter": "Azure and AI services the key growth driver; Microsoft 365 Copilot adoption ramping; industry-leading margins. Verify the latest quarterly release for current figures.",
   "netIncome": "~US$88B (FY2024).",
   "marketNote": "Among the two or three most valuable companies in the world."
  },
  "strategy": {
   "corp": "Make Azure the platform for enterprise AI and put a Copilot into every product; monetize the OpenAI partnership across the stack while growing cloud and subscriptions.",
   "marketing": "Enterprise-first go-to-market with bundling and volume licensing; \"Copilot\" as the unifying AI brand layered onto tools with billions of existing seats.",
   "intel": "Compete with AWS and Google in cloud/AI, and with Google in productivity and search (Bing + Copilot); manage OpenAI-relationship dynamics and the huge AI-datacenter capex bill.",
   "update": "Rolling Copilot into Windows, Office, GitHub and Dynamics; expanding AI datacenter capacity; integrating Activision Blizzard into gaming."
  },
  "aboutMore": "Microsoft spans cloud (Azure), productivity (Microsoft 365), Windows, gaming (Xbox/Activision), and LinkedIn. Its deep partnership with OpenAI and the Copilot rollout put AI at the center of every product line, making Azure a prime AI-infrastructure beneficiary.",
  "leadership": [
   {
    "name": "Satya Nadella",
    "role": "Chairman & CEO",
    "note": "Led the cloud-and-AI transformation of Microsoft."
   },
   {
    "name": "Amy Hood",
    "role": "EVP & CFO",
    "note": "Finance chief through the Azure/AI growth era."
   }
  ],
  "acquisitions": [
   "Activision Blizzard (2023, ~US$69B)",
   "LinkedIn (2016, ~US$26B)",
   "Nuance (2022, ~US$19.7B)",
   "GitHub (2018, ~US$7.5B)",
   "OpenAI (multibillion strategic investment)"
  ],
  "risks": [
   "Antitrust scrutiny (esp. gaming, bundling)",
   "Heavy AI capex vs return timing",
   "OpenAI-relationship dependence/complexity",
   "Cloud competition",
   "Security-reputation incidents"
  ],
  "competitors": [
   "Amazon AWS & Google Cloud",
   "Google (productivity/AI)",
   "Sony (gaming)",
   "Salesforce/enterprise SaaS"
  ],
  "keyMetrics": {
   "marketCap": "~US$3T (top tier)",
   "peRatio": "~30–37x",
   "dividend": "~0.7% yield + buybacks",
   "grossMargin": "~70%",
   "netMargin": "~35%",
   "rdSpend": "~US$30B/yr",
   "cashDebt": "Large net cash"
  },
  "revenueHistory": [
   {
    "y": "FY21",
    "v": 168088
   },
   {
    "y": "FY22",
    "v": 198270
   },
   {
    "y": "FY23",
    "v": 211915
   },
   {
    "y": "FY24",
    "v": 245122
   }
  ]
 },
 "NFLX": {
  "legalName": "Netflix, Inc.",
  "founded": "August 1997",
  "sector": "Streaming Media & Entertainment",
  "hq": "121 Albright Way, Los Gatos, CA 95032, USA",
  "phone": "+1 408-540-3700",
  "website": "netflix.com",
  "ir": "Investor Relations — ir.netflix.net",
  "ceo": "Ted Sarandos & Greg Peters (Co-CEOs)",
  "employees": "~14,000",
  "about": "The world's largest subscription streaming service. Netflix pioneered internet TV, reshaped how the world watches, produces hit original content globally, and is now scaling advertising and gaming.",
  "founders": [
   {
    "name": "Reed Hastings",
    "role": "Co-founder, Executive Chairman",
    "background": "Software entrepreneur (sold Pure Software) who co-founded Netflix in 1997 — the idea famously sparked by a US$40 late fee on a rented VHS. Long-time CEO who drove the DVD-to-streaming pivot.",
    "strength": "Bold strategic reinvention and a distinctive high-performance culture (\"Netflix Culture\") — repeatedly cannibalized his own business before rivals could."
   },
   {
    "name": "Marc Randolph",
    "role": "Co-founder, first CEO",
    "background": "Marketing entrepreneur who built the original DVD-by-mail website and ran day-to-day operations in the earliest years.",
    "strength": "Product marketing and startup execution — turned the concept into a working business."
   }
  ],
  "products": [
   "Netflix streaming service",
   "Original films & series (\"Netflix Originals\")",
   "Netflix Games",
   "Ad-supported tier"
  ],
  "services": [
   "Subscription video-on-demand (multiple tiers)",
   "Advertising (ad-supported plan)",
   "Cloud gaming",
   "Global content production & licensing"
  ],
  "advantages": [
   "Largest global streaming subscriber base and data on viewing habits",
   "World-class original-content engine and recommendation algorithms",
   "Global production footprint & local-language hits",
   "First-mover brand in streaming"
  ],
  "firsts": {
   "product": "DVD-by-mail rental website (1998) — rent DVDs online, delivered by post.",
   "sixMonths": "Launched 1998 with pay-per-rental DVDs; quickly shifted to the flat-fee, no-late-fee subscription model that defined it. Reportedly offered itself to Blockbuster for US$50M and was turned down.",
   "businessPlan": "Rent DVDs by mail with no late fees, then move to streaming as bandwidth improved — \"become HBO faster than HBO can become us.\"",
   "firstRevenue": "Per-DVD rental fees (1998), then the monthly subscription (1999)."
  },
  "milestones": [
   {
    "y": "1997",
    "e": "Founded by Hastings & Randolph."
   },
   {
    "y": "1999",
    "e": "Subscription DVD-by-mail model launches."
   },
   {
    "y": "2002",
    "e": "IPO."
   },
   {
    "y": "2007",
    "e": "Streaming launches."
   },
   {
    "y": "2013",
    "e": "House of Cards — original content era begins."
   },
   {
    "y": "2016",
    "e": "Global launch in ~190 countries."
   },
   {
    "y": "2022-23",
    "e": "Password-sharing crackdown & ad-supported tier."
   },
   {
    "y": "2024-26",
    "e": "Advertising and live events scale; profitability and margins expand."
   }
  ],
  "successes": [
   "Killing Blockbuster and inventing internet TV.",
   "Original content — from House of Cards to global phenomenons like Squid Game.",
   "Global expansion to 190+ countries.",
   "The paid-sharing + ad-tier reset that reaccelerated growth and profit."
  ],
  "failures": [
   "Qwikster (2011) — a botched plan to split DVD and streaming, plus a price hike, cost ~800,000 subscribers and crashed the stock.",
   "2022 subscriber decline that briefly halved the share price.",
   "Expensive content misses and rising competition (streaming wars)."
  ],
  "financials": {
   "asOf": "FY2024 — verify latest quarter",
   "revenue": "~US$39B",
   "lastQuarter": "Subscriber and ad-tier growth with expanding operating margins; strong free cash flow. Verify the latest quarterly release for current figures.",
   "netIncome": "~US$8.7B (FY2024).",
   "marketNote": "Large-cap; the streaming profitability leader."
  },
  "strategy": {
   "corp": "Grow revenue per member through advertising, paid sharing and live events while continuing to lead in global original content and improving margins.",
   "marketing": "Data-driven content marketing and a globally recognized brand; buzzy originals drive organic word-of-mouth; the ad tier opens a lower price point to widen the funnel.",
   "intel": "Compete with Disney+, Amazon Prime Video, YouTube and others for attention and content; the key levers are ad-revenue scaling, churn management and content ROI.",
   "update": "Scaling the ad-supported tier and live programming (sports/events), enforcing paid sharing, and expanding gaming — all while holding content-cost discipline."
  },
  "aboutMore": "The company that invented modern streaming, Netflix has ~300M members worldwide and has pivoted to profitability, an ad-supported tier, password-sharing crackdowns, and live events/gaming — shifting from pure subscriber growth to margin and revenue-per-member.",
  "leadership": [
   {
    "name": "Ted Sarandos",
    "role": "Co-CEO",
    "note": "Content chief; oversees the global content slate."
   },
   {
    "name": "Greg Peters",
    "role": "Co-CEO",
    "note": "Product/technology and the ads + pricing strategy."
   },
   {
    "name": "Spencer Neumann",
    "role": "CFO",
    "note": "Drove the pivot to free-cash-flow and margins."
   }
  ],
  "acquisitions": [
   "Millarworld (2017)",
   "Roald Dahl Story Company (2021)",
   "Night School Studio / Boss Fight / Next Games (gaming)",
   "Animal Logic (2022)"
  ],
  "risks": [
   "Streaming saturation & churn",
   "Content-spend intensity",
   "Intense competition (Disney+, Amazon, YouTube)",
   "Ad-tier execution",
   "FX exposure across global base"
  ],
  "competitors": [
   "Disney+/Hulu",
   "Amazon Prime Video",
   "YouTube",
   "Max/Paramount+",
   "Apple TV+"
  ],
  "keyMetrics": {
   "marketCap": "~US$300–400B",
   "peRatio": "~35–45x",
   "dividend": "None",
   "grossMargin": "~45%",
   "netMargin": "~20%+",
   "rdSpend": "~US$2.5B tech (content is separate)",
   "cashDebt": "Now free-cash-flow positive; moderate debt"
  },
  "revenueHistory": [
   {
    "y": "2021",
    "v": 29698
   },
   {
    "y": "2022",
    "v": 31616
   },
   {
    "y": "2023",
    "v": 33723
   },
   {
    "y": "2024",
    "v": 39001
   }
  ]
 },
 "AVGO": {
  "legalName": "Broadcom Inc.",
  "founded": "1991 (Broadcom Corp.) / 1961 (Avago heritage)",
  "sector": "Semiconductors & Infrastructure Software",
  "hq": "3421 Hillview Avenue, Palo Alto, CA 94304, USA",
  "phone": "+1 650-427-6000",
  "website": "broadcom.com",
  "ir": "Investor Relations — investors.broadcom.com",
  "ceo": "Hock Tan (President & CEO)",
  "employees": "~37,000",
  "about": "A semiconductor and infrastructure-software powerhouse. Broadcom makes networking, custom AI (ASIC) and connectivity chips — and, after buying VMware, is now also a major enterprise-software company. A key enabler of AI data-center networking and custom accelerators.",
  "founders": [
   {
    "name": "Henry Samueli",
    "role": "Co-founder of Broadcom Corp., Chairman",
    "background": "UCLA electrical-engineering professor; co-founded Broadcom Corporation in 1991 to commercialize communications chip technology.",
    "strength": "Communications and mixed-signal chip engineering — a technical founder and prolific inventor."
   },
   {
    "name": "Henry Nicholas",
    "role": "Co-founder of Broadcom Corp.",
    "background": "Samueli's PhD student at UCLA; co-founded and led Broadcom Corp. as the aggressive business driver.",
    "strength": "Aggressive growth and dealmaking that scaled Broadcom into a networking leader."
   },
   {
    "name": "Hock Tan",
    "role": "CEO (Avago/Broadcom Inc.)",
    "background": "Ran Avago Technologies (spun out of HP/Agilent's semiconductor unit) and acquired Broadcom Corp. in 2016, taking its name.",
    "strength": "Master capital allocator and acquirer — built today's Broadcom through disciplined M&A and cost discipline."
   }
  ],
  "products": [
   "Networking switch/routing silicon (Tomahawk, Jericho)",
   "Custom AI accelerators (ASICs for hyperscalers)",
   "Broadband, Wi-Fi & connectivity chips",
   "Storage and optical components"
  ],
  "services": [
   "VMware enterprise software (virtualization, cloud)",
   "Mainframe & security software (CA, Symantec)",
   "Custom silicon design services for hyperscalers"
  ],
  "advantages": [
   "Leading merchant networking silicon for AI clusters",
   "Custom-ASIC partner to hyperscalers (a major AI growth vector)",
   "Diversified, high-margin franchises with pricing power",
   "VMware adds sticky, recurring software revenue"
  ],
  "firsts": {
   "product": "Broadband communications chips (set-top box, cable-modem silicon) in the early 1990s.",
   "sixMonths": "Broadcom Corp. started in 1991 from a UCLA lab, initially funded by the founders and early communications-chip contracts.",
   "businessPlan": "Commercialize advanced communications silicon (broadband, networking) for the internet build-out; the modern company is built on acquiring and optimizing franchises.",
   "firstRevenue": "Communications chips for cable/broadband equipment makers."
  },
  "milestones": [
   {
    "y": "1991",
    "e": "Broadcom Corp. founded by Samueli & Nicholas."
   },
   {
    "y": "1998",
    "e": "Broadcom Corp. IPO."
   },
   {
    "y": "2005",
    "e": "Avago spun out of Agilent/HP semiconductor unit."
   },
   {
    "y": "2016",
    "e": "Avago acquires Broadcom Corp. (US$37B) and takes the Broadcom name."
   },
   {
    "y": "2019",
    "e": "Acquires CA Technologies & Symantec enterprise (software pivot)."
   },
   {
    "y": "2023",
    "e": "Acquires VMware (~US$69B)."
   },
   {
    "y": "2024-26",
    "e": "Custom AI ASICs and AI networking become major growth drivers."
   }
  ],
  "successes": [
   "Custom AI accelerators + networking — a top beneficiary of the AI build-out.",
   "One of the great M&A roll-ups in tech under Hock Tan.",
   "VMware — a large, recurring software franchise.",
   "Consistently high margins and cash returns."
  ],
  "failures": [
   "Blocked US$117B hostile bid for Qualcomm (2018) — halted by the US government.",
   "Aggressive VMware price/licensing changes angered many customers.",
   "Integration and customer-retention risk from its acquisition-heavy model."
  ],
  "financials": {
   "asOf": "FY2024 (ended Nov 2024) — verify latest quarter",
   "revenue": "~US$51.6B",
   "lastQuarter": "AI-related semiconductor revenue (custom accelerators + networking) growing fast; VMware lifting software mix and margins. Verify the latest quarterly release for current figures.",
   "netIncome": "High free-cash-flow generation.",
   "marketNote": "One of the most valuable semiconductor companies in the world."
  },
  "strategy": {
   "corp": "Own high-value, defensible franchises in semiconductors (AI networking + custom ASICs) and infrastructure software (VMware), run them for margin and cash, and keep acquiring.",
   "marketing": "Deep, direct relationships with a small set of very large customers (hyperscalers, OEMs); sell mission-critical silicon and software rather than brand.",
   "intel": "In AI, custom ASICs compete with NVIDIA/AMD merchant GPUs for hyperscaler workloads; networking competes with NVIDIA/Mellanox and Marvell. Customer concentration and VMware churn are the watch-items.",
   "update": "Scaling custom AI accelerator programs with multiple hyperscalers and AI-networking silicon, while completing the VMware integration and shifting the mix toward recurring software."
  },
  "aboutMore": "Broadcom is a semiconductor and infrastructure-software powerhouse assembled through disciplined M&A. It designs custom AI accelerators (XPUs) and networking silicon for hyperscalers — a quiet but massive AI beneficiary — and, since the VMware deal, is a major enterprise-software player.",
  "leadership": [
   {
    "name": "Hock Tan",
    "role": "President & CEO",
    "note": "Acquisition-driven operator who built Broadcom into a giant."
   },
   {
    "name": "Kirsten Spears",
    "role": "CFO",
    "note": "Finance chief across the semi + software portfolio."
   }
  ],
  "acquisitions": [
   "VMware (2023, ~US$69B)",
   "CA Technologies (2018, ~US$18.9B)",
   "Symantec enterprise (2019, ~US$10.7B)",
   "Brocade (2017)",
   "Original Broadcom (Avago merger, 2016)"
  ],
  "risks": [
   "Acquisition-integration and debt load",
   "Hyperscaler custom-silicon concentration",
   "VMware pricing-model backlash",
   "Cyclical semiconductor demand",
   "Regulatory scrutiny of big deals"
  ],
  "competitors": [
   "Marvell (custom silicon)",
   "NVIDIA (networking)",
   "Qualcomm/MediaTek (connectivity)",
   "VMware alternatives (software)"
  ],
  "keyMetrics": {
   "marketCap": "~US$700B–1T",
   "peRatio": "~30–40x",
   "dividend": "~1.2% yield (grower)",
   "grossMargin": "~60%+",
   "netMargin": "~25–35%",
   "rdSpend": "~US$9B/yr",
   "cashDebt": "Significant debt from VMware; strong cash flow"
  },
  "revenueHistory": [
   {
    "y": "FY21",
    "v": 27450
   },
   {
    "y": "FY22",
    "v": 33203
   },
   {
    "y": "FY23",
    "v": 35819
   },
   {
    "y": "FY24",
    "v": 51574
   }
  ]
 },
 "META": {
  "legalName": "Meta Platforms, Inc.",
  "founded": "February 2004",
  "sector": "Social Media, Advertising & AI",
  "hq": "1 Meta Way, Menlo Park, CA 94025, USA",
  "phone": "+1 650-543-4800",
  "website": "meta.com",
  "ir": "Investor Relations — investor.atmeta.com",
  "ceo": "Mark Zuckerberg (Founder, Chairman & CEO)",
  "employees": "~74,000",
  "about": "The company behind Facebook, Instagram, WhatsApp and Messenger — a ~3-billion-user advertising giant now investing heavily in AI (the open Llama models) and the metaverse (Reality Labs).",
  "founders": [
   {
    "name": "Mark Zuckerberg",
    "role": "Founder, Chairman & CEO",
    "background": "Started Facebook in his Harvard dorm in 2004. Retains voting control and has led the company through every pivot (mobile, video, AI, metaverse).",
    "strength": "Aggressive long-term platform strategy and willingness to spend massively on multi-year bets (AI, Reality Labs); fast product iteration and acquisition instincts (Instagram, WhatsApp)."
   },
   {
    "name": "Eduardo Saverin, Dustin Moskovitz, Chris Hughes, Andrew McCollum",
    "role": "Co-founders",
    "background": "Zuckerberg's Harvard classmates who co-founded Facebook — handling business, engineering, communications and graphics in the earliest days.",
    "strength": "Early product, business and engineering muscle that got Facebook off the ground and across campuses."
   }
  ],
  "products": [
   "Facebook",
   "Instagram",
   "WhatsApp",
   "Messenger",
   "Threads",
   "Quest VR headsets & Ray-Ban Meta smart glasses"
  ],
  "services": [
   "Digital advertising (its core revenue)",
   "AI assistant (Meta AI) & open Llama models",
   "Reality Labs / metaverse platforms",
   "Business messaging & commerce"
  ],
  "advantages": [
   "~3 billion daily users across a family of apps",
   "World-class ad-targeting and recommendation AI",
   "Open-source Llama models building an AI ecosystem",
   "Enormous scale and cash flow to fund long bets"
  ],
  "firsts": {
   "product": "\"TheFacebook\" (2004) — a Harvard-only social network.",
   "sixMonths": "Launched from a dorm room; spread campus-to-campus across universities before opening to everyone in 2006. Early US$500K angel investment from Peter Thiel.",
   "businessPlan": "Connect people through a real-identity social network, then monetize the attention and social graph with advertising.",
   "firstRevenue": "Early banner ads and Microsoft's ad partnership; the news-feed ad model later became a money machine."
  },
  "milestones": [
   {
    "y": "2004",
    "e": "Founded by Zuckerberg & classmates at Harvard."
   },
   {
    "y": "2006",
    "e": "News Feed launches; opens to the public."
   },
   {
    "y": "2012",
    "e": "IPO; acquires Instagram (US$1B)."
   },
   {
    "y": "2014",
    "e": "Acquires WhatsApp (US$19B) and Oculus."
   },
   {
    "y": "2021",
    "e": "Renames to Meta; big metaverse bet."
   },
   {
    "y": "2023",
    "e": "\"Year of Efficiency\" layoffs; open-source Llama models."
   },
   {
    "y": "2024-26",
    "e": "Meta AI and Llama scale; AI-driven ad growth; smart glasses momentum."
   }
  ],
  "successes": [
   "Facebook + the Instagram/WhatsApp acquisitions — a social-media near-monopoly.",
   "The mobile-advertising transition — turned a desktop business into a mobile juggernaut.",
   "Open Llama models positioning Meta at the center of open AI.",
   "The 2023 efficiency drive that restored margins and the stock."
  ],
  "failures": [
   "Reality Labs/metaverse — tens of billions in cumulative operating losses with little revenue so far.",
   "Cambridge Analytica and repeated privacy scandals & fines.",
   "Facebook Home phone and other product flops.",
   "2022 ad-slowdown + Apple's ATT privacy change that cratered targeting and the stock."
  ],
  "financials": {
   "asOf": "FY2024 — verify latest quarter",
   "revenue": "~US$164.5B (almost all advertising)",
   "lastQuarter": "Strong ad revenue growth powered by AI-driven targeting and Reels; Reality Labs still deeply loss-making; heavy AI capex. Verify the latest quarterly release for current figures.",
   "netIncome": "~US$62B (FY2024).",
   "marketNote": "Mega-cap; among the most valuable companies globally."
  },
  "strategy": {
   "corp": "Use AI to boost engagement and ad performance across the app family, lead open-source AI with Llama, and keep funding long-term bets (AI assistants, smart glasses, the metaverse) from advertising cash flow.",
   "marketing": "Self-serve advertising platform is the product; consumer apps grow largely organically/virally. Position Llama as the open alternative to closed AI models to win developers.",
   "intel": "Compete with TikTok/YouTube for attention and with Google in advertising; in AI, Llama competes with OpenAI/Google. Regulation (privacy, antitrust) and Reality Labs losses are the key risks.",
   "update": "Embedding Meta AI across apps, shipping new Llama models and Ray-Ban smart glasses, and pouring capex into AI infrastructure while keeping the ad engine growing."
  },
  "aboutMore": "Meta runs the world's largest social/advertising network — Facebook, Instagram, WhatsApp, Messenger — reaching billions daily. Its 'Year of Efficiency' restored margins, while it spends heavily on AI (Llama, recommendation engines) and the long-shot Reality Labs metaverse bet.",
  "leadership": [
   {
    "name": "Mark Zuckerberg",
    "role": "Founder, Chairman & CEO",
    "note": "Controls the company via super-voting shares."
   },
   {
    "name": "Susan Li",
    "role": "CFO",
    "note": "Finance chief through the efficiency and AI-capex era."
   },
   {
    "name": "Andrew Bosworth",
    "role": "CTO",
    "note": "Leads Reality Labs and AI hardware."
   }
  ],
  "acquisitions": [
   "Instagram (2012, ~US$1B)",
   "WhatsApp (2014, ~US$19B)",
   "Oculus (2014, ~US$2B)",
   "Within/CTRL-Labs and AI/AR tuck-ins"
  ],
  "risks": [
   "Ad-market cyclicality & signal loss (privacy)",
   "Reality Labs losses",
   "Regulatory/antitrust pressure globally",
   "Heavy AI capex",
   "Platform-competition for attention (TikTok)"
  ],
  "competitors": [
   "Google (ads)",
   "TikTok/ByteDance",
   "Amazon (ads)",
   "Apple (privacy platform)",
   "Snap/X"
  ],
  "keyMetrics": {
   "marketCap": "~US$1.2–1.5T",
   "peRatio": "~24–30x",
   "dividend": "Initiated small dividend + buybacks",
   "grossMargin": "~80%",
   "netMargin": "~30%+",
   "rdSpend": "~US$40B/yr",
   "cashDebt": "Large net cash"
  },
  "revenueHistory": [
   {
    "y": "2021",
    "v": 117929
   },
   {
    "y": "2022",
    "v": 116609
   },
   {
    "y": "2023",
    "v": 134902
   },
   {
    "y": "2024",
    "v": 164501
   }
  ]
 },
 "QCOM": {
  "legalName": "Qualcomm Incorporated",
  "founded": "1985",
  "sector": "Semiconductors — Wireless, Mobile & Edge AI",
  "hq": "5775 Morehouse Drive, San Diego, CA 92121, USA",
  "phone": "+1 858-587-1121",
  "website": "qualcomm.com",
  "ir": "Investor Relations — investor.qualcomm.com",
  "ceo": "Cristiano Amon (President & CEO)",
  "employees": "~49,000",
  "about": "The leader in wireless and mobile chips. Qualcomm's Snapdragon processors power much of the smartphone world, and it earns lucrative royalties on the cellular (CDMA/4G/5G) patents that underpin modern mobile — now expanding into automotive, PCs and edge AI.",
  "founders": [
   {
    "name": "Irwin Jacobs",
    "role": "Co-founder, former Chairman/CEO",
    "background": "MIT-trained engineer and professor; co-founded Linkabit and then Qualcomm in 1985. Champion of CDMA as the basis of modern cellular.",
    "strength": "Communications-theory brilliance plus the strategic vision to bet on CDMA and build a licensing empire around it."
   },
   {
    "name": "Andrew Viterbi",
    "role": "Co-founder",
    "background": "Inventor of the Viterbi algorithm (fundamental to digital communications); co-founded both Linkabit and Qualcomm.",
    "strength": "Foundational communications engineering — his algorithms are used in virtually all wireless and many other digital systems."
   },
   {
    "name": "Harvey White, Klein Gilhousen, Franklin Antonio, Adelia Coffman, Andrew Cohen",
    "role": "Co-founders",
    "background": "The rest of the seven-person founding team (engineering, operations and finance) that started Qualcomm in Jacobs's den in 1985.",
    "strength": "Deep wireless engineering and the operational team that scaled the CDMA vision into an industry."
   }
  ],
  "products": [
   "Snapdragon mobile processors (SoCs & modems)",
   "Snapdragon automotive (digital cockpit / ADAS)",
   "Snapdragon X PC processors (Arm-based Windows laptops)",
   "RF front-end, Wi-Fi & IoT/edge-AI chips"
  ],
  "services": [
   "Patent licensing (QTL) — cellular standards royalties",
   "Reference designs & chipsets (QCT)",
   "Automotive & IoT platforms"
  ],
  "advantages": [
   "Essential 3G/4G/5G patent portfolio generating high-margin royalties",
   "Leading merchant mobile-SoC and modem technology",
   "Growing diversification into autos, PCs and edge AI",
   "On-device AI leadership for phones and laptops"
  ],
  "firsts": {
   "product": "OmniTRACS (late 1980s) — a satellite messaging/tracking system for trucking fleets, Qualcomm's first big commercial product.",
   "sixMonths": "Founded 1985 in San Diego by seven veterans of Linkabit; the name means \"Quality Communications.\" Early revenue came from contract R&D and OmniTRACS before CDMA.",
   "businessPlan": "Commercialize advanced wireless communications; the pivotal bet was proving CDMA could work for cellular and licensing it to the whole industry.",
   "firstRevenue": "Contract engineering and OmniTRACS fleet systems, then CDMA chipsets and licensing in the 1990s."
  },
  "milestones": [
   {
    "y": "1985",
    "e": "Founded by Jacobs, Viterbi and five others."
   },
   {
    "y": "1989",
    "e": "Demonstrates CDMA for cellular."
   },
   {
    "y": "1991",
    "e": "IPO."
   },
   {
    "y": "1990s-2000s",
    "e": "CDMA adopted globally; Qualcomm builds a licensing empire."
   },
   {
    "y": "2007+",
    "e": "Snapdragon powers the smartphone era."
   },
   {
    "y": "2019",
    "e": "Settles a major legal fight with Apple; 5G ramp."
   },
   {
    "y": "2023-26",
    "e": "Diversifies into automotive, Arm-based PCs (Snapdragon X) and on-device AI."
   }
  ],
  "successes": [
   "Betting on CDMA and building one of tech's most profitable licensing businesses.",
   "Snapdragon — the merchant SoC that powers much of the Android world.",
   "5G leadership.",
   "Successful diversification into automotive design wins and AI PCs."
  ],
  "failures": [
   "Global antitrust and licensing battles (with regulators, Apple, the FTC) that pressured the royalty model.",
   "The blocked Broadcom takeover attempt (2018) and Qualcomm's own failed NXP acquisition (2018).",
   "Repeated risk of losing Apple modem business as Apple builds its own.",
   "Missed being a bigger player in data-center/AI-accelerator silicon."
  ],
  "financials": {
   "asOf": "FY2024 (ended Sep 2024) — verify latest quarter",
   "revenue": "~US$38.9B",
   "lastQuarter": "Handset chips plus fast-growing automotive and IoT; licensing (QTL) remains a high-margin profit engine. Verify the latest quarterly release for current figures.",
   "netIncome": "Strong margins led by licensing.",
   "marketNote": "Large-cap; a bet on 5G, edge AI and diversification beyond phones."
  },
  "strategy": {
   "corp": "Diversify beyond the smartphone into automotive, PCs, IoT and edge AI while defending the cellular licensing franchise; position Snapdragon as the platform for on-device generative AI.",
   "marketing": "Ingredient-brand strategy (\"Snapdragon inside\" devices) plus deep engineering partnerships with OEMs and automakers; licensing sold to virtually every handset maker.",
   "intel": "Manage the risk of Apple in-housing modems, compete with MediaTek in mobile SoCs and with Intel/AMD in Arm PCs; the growth bet is automotive design-win backlog and edge AI.",
   "update": "Ramping Snapdragon X Arm PCs and automotive design wins, pushing on-device AI, and diversifying revenue as it reduces reliance on Apple and premium handsets."
  },
  "aboutMore": "Qualcomm is the leader in smartphone modems and mobile SoCs (Snapdragon) and the owner of a lucrative wireless-patent licensing business (QTL). It is diversifying into automotive, IoT, and PCs (Snapdragon X Arm laptops) to reduce its handset dependence.",
  "leadership": [
   {
    "name": "Cristiano Amon",
    "role": "President & CEO",
    "note": "Drives diversification into auto, PC, and edge AI."
   },
   {
    "name": "Akash Palkhiwala",
    "role": "CFO",
    "note": "Finance chief across chips + licensing."
   }
  ],
  "acquisitions": [
   "Nuvia (2021, ~US$1.4B) — Arm CPU cores for PCs",
   "CSR (2015)",
   "Failed NXP bid (2018, ~US$44B, blocked)",
   "Autotalks / Veoneer arm (automotive)"
  ],
  "risks": [
   "Apple designing its own modems",
   "Handset-market maturity/cyclicality",
   "Licensing-model legal challenges",
   "China exposure",
   "Arm-PC adoption uncertainty"
  ],
  "competitors": [
   "MediaTek (mobile SoCs)",
   "Apple (in-house silicon)",
   "NVIDIA (automotive/edge)",
   "Intel/AMD (PC chips)"
  ],
  "keyMetrics": {
   "marketCap": "~US$180–200B",
   "peRatio": "~15–22x",
   "dividend": "~2% yield",
   "grossMargin": "~56%",
   "netMargin": "~25%",
   "rdSpend": "~US$8.8B/yr",
   "cashDebt": "Net cash; steady buybacks"
  },
  "revenueHistory": [
   {
    "y": "FY21",
    "v": 33566
   },
   {
    "y": "FY22",
    "v": 44200
   },
   {
    "y": "FY23",
    "v": 35820
   },
   {
    "y": "FY24",
    "v": 38962
   }
  ]
 },
 "BRKB": {
  "legalName": "Berkshire Hathaway Inc. (Class B)",
  "founded": "1839 (textiles); Buffett took control 1965",
  "sector": "Diversified Holding Company — Insurance, Rail, Energy, Consumer",
  "hq": "3555 Farnam Street, Omaha, NE 68131, USA",
  "phone": "+1 402-346-1400",
  "website": "berkshirehathaway.com",
  "ir": "Investor Relations — berkshirehathaway.com (annual letter & meeting)",
  "ceo": "Greg Abel (President & CEO since Jan 2026); Warren Buffett, Chairman",
  "employees": "~392,000 (across operating subsidiaries)",
  "about": "One of the world's largest holding companies, built by Warren Buffett over 60 years from a failing textile mill into a diversified colossus. Berkshire owns insurance giants (GEICO, Berkshire Hathaway Reinsurance), the BNSF Railway, Berkshire Hathaway Energy, and dozens of consumer and industrial businesses — plus a giant equity portfolio (Apple, American Express, Coca-Cola, Chevron).",
  "aboutMore": "The insurance 'float' — premiums held before claims are paid — has funded decades of acquisitions and stock purchases, compounding book value at a rate that beat the S&P 500 over the long run. In January 2026 Greg Abel succeeded Buffett as CEO, the first leadership change since 1965, inheriting a record cash pile of nearly US$400B.",
  "founders": [
   {
    "name": "Warren Buffett",
    "role": "Chairman (former CEO 1965–2025)",
    "background": "Born Omaha 1930. Studied under Benjamin Graham at Columbia; ran Buffett Partnership before taking control of Berkshire Hathaway, then a struggling textile maker, in 1965. Redirected its capital into insurance and equities to build the modern conglomerate.",
    "strength": "The greatest capital allocator of the modern era — value investing, insurance-float leverage, and a decentralized ownership model that lets great managers run their businesses."
   },
   {
    "name": "Charlie Munger (1924–2023)",
    "role": "Vice Chairman (1978–2023)",
    "background": "Lawyer-turned-investor and Buffett's lifelong partner. Pushed Buffett beyond deep-value 'cigar butts' toward buying wonderful businesses at fair prices (See's Candies, Coca-Cola).",
    "strength": "Multidisciplinary rationality and the 'quality over cheapness' philosophy that shaped Berkshire's best investments."
   }
  ],
  "leadership": [
   {
    "name": "Greg Abel",
    "role": "President & CEO",
    "note": "Ran Berkshire Hathaway Energy; named successor in 2021, took over as CEO Jan 1, 2026."
   },
   {
    "name": "Warren Buffett",
    "role": "Chairman",
    "note": "Remains Chairman and the company's guiding investor voice."
   },
   {
    "name": "Ajit Jain",
    "role": "Vice Chairman, Insurance Operations",
    "note": "Architect of Berkshire's reinsurance and insurance underwriting engine."
   }
  ],
  "products": [
   "Insurance & reinsurance (GEICO, Gen Re, BH Reinsurance)",
   "BNSF Railway (freight rail)",
   "Berkshire Hathaway Energy (utilities, pipelines, renewables)",
   "Manufacturing (Precision Castparts, Lubrizol, Marmon)",
   "Consumer brands (See's Candies, Dairy Queen, Duracell, Fruit of the Loom)",
   "Retail & housing (Clayton Homes, Nebraska Furniture Mart)"
  ],
  "services": [
   "Insurance underwriting & float management",
   "Long-term equity investing (Apple, Amex, Coca-Cola, Chevron, Occidental)",
   "Capital allocation to wholly-owned subsidiaries",
   "Share repurchases"
  ],
  "advantages": [
   "Massive, low-cost insurance float to invest",
   "Fortress balance sheet + ~US$397B cash for opportunistic deals",
   "Decentralized model attracts family-business sellers",
   "Buffett/Munger reputation and permanent-capital time horizon"
  ],
  "firsts": {
   "product": "Textiles (Berkshire Fine Spinning + Hathaway Manufacturing merged 1955).",
   "sixMonths": "Buffett began buying the cheap, declining textile stock in 1962 and took control in 1965 — a purchase he later called his biggest investing mistake because the textile business itself was doomed.",
   "businessPlan": "Redeploy the textile company's cash into insurance (National Indemnity, 1967) and use the float to buy businesses and stocks — turning a dying mill into an investment engine.",
   "firstRevenue": "Textile sales, quickly supplemented by insurance premiums after the 1967 National Indemnity acquisition."
  },
  "milestones": [
   {
    "y": "1965",
    "e": "Buffett takes control of Berkshire Hathaway."
   },
   {
    "y": "1967",
    "e": "Buys National Indemnity — enters insurance, unlocking float."
   },
   {
    "y": "1972",
    "e": "Acquires See's Candies — the pivot to quality businesses."
   },
   {
    "y": "1988",
    "e": "Begins buying Coca-Cola, a signature long-term holding."
   },
   {
    "y": "1996",
    "e": "Introduces Class B (BRK.B) shares for smaller investors."
   },
   {
    "y": "2010",
    "e": "Acquires BNSF Railway (~US$34B)."
   },
   {
    "y": "2016",
    "e": "Starts building a giant Apple position — becomes its largest stock holding."
   },
   {
    "y": "2023",
    "e": "Charlie Munger dies at 99."
   },
   {
    "y": "2026",
    "e": "Greg Abel becomes CEO; Buffett stays Chairman."
   }
  ],
  "acquisitions": [
   "National Indemnity (1967)",
   "See's Candies (1972)",
   "GEICO (full control 1996)",
   "General Re (1998)",
   "BNSF Railway (2010)",
   "Lubrizol (2011)",
   "Precision Castparts (2016, ~US$37B)"
  ],
  "successes": [
   "Compounded book value far above the S&P 500 over 1965–present.",
   "Insurance-float model funded decades of compounding.",
   "Apple stake became one of the most profitable equity investments ever.",
   "Built a durable, decentralized conglomerate that outlives its founders."
  ],
  "failures": [
   "The original textile business — Buffett's self-described worst investment.",
   "Dexter Shoe (1993) — bought with Berkshire stock, went to zero; a costly error.",
   "Missed much of the early big-tech run before the Apple stake.",
   "Company C stake (2011–2018) — largely unsuccessful and exited."
  ],
  "risks": [
   "Succession/key-person risk after the Buffett era.",
   "Insurance catastrophe exposure (hurricanes, earthquakes).",
   "Huge cash pile is a drag if it can't be deployed at good returns.",
   "Concentration in a few big equity holdings (esp. Apple).",
   "Size makes needle-moving acquisitions hard to find."
  ],
  "competitors": [
   "Other insurers (Chubb, Progressive, Travelers)",
   "Private-equity acquirers (Blackstone, KKR)",
   "Index funds for investor capital",
   "Diversified holdcos (Markel, Loews)"
  ],
  "keyMetrics": {
   "marketCap": "~US$1.0T (among the largest US companies)",
   "peRatio": "n/a (holding co; valued on book value & operating earnings)",
   "dividend": "Pays no dividend — reinvests all earnings",
   "grossMargin": "n/a (conglomerate)",
   "netMargin": "Varies widely with investment gains/losses",
   "rdSpend": "n/a",
   "cashDebt": "Record ~US$397B cash (Q1 2026); low leverage, AAA-like balance sheet"
  },
  "revenueHistory": [
   {
    "y": "2021",
    "v": 276094
   },
   {
    "y": "2022",
    "v": 234190
   },
   {
    "y": "2023",
    "v": 364482
   },
   {
    "y": "2024",
    "v": 371000
   }
  ],
  "financials": {
   "asOf": "Q1 2026 (first quarter under CEO Greg Abel)",
   "revenue": "FY2024 total revenue ~US$371B",
   "lastQuarter": "Q1 2026: operating earnings US$11.35B, up ~18% YoY; record cash pile rose to more than US$397B (from ~US$373B at end-2025).",
   "netIncome": "GAAP net income swings sharply with equity-portfolio mark-to-market; operating earnings are the cleaner gauge.",
   "marketNote": "~US$1 trillion market cap; Class B (BRK.B) is the retail-accessible share.",
   "sources": [
    {
     "label": "Berkshire Q1 2026 coverage (CNN)",
     "url": "https://www.cnn.com/2026/05/02/business/berkshire-hathaway-earnings-buffett"
    },
    {
     "label": "SEC DEF 14A FY2026",
     "url": "https://www.sec.gov/Archives/edgar/data/1067983/000119312526106253/d882687ddef14a.htm"
    }
   ]
  },
  "strategy": {
   "corp": "Own a diversified portfolio of high-quality, cash-generative businesses run autonomously, and allocate the resulting capital (plus insurance float) to acquisitions, equities, and buybacks. Under Greg Abel, continuity of the decentralized model with a mandate to deploy the record cash pile.",
   "marketing": "Berkshire itself does little corporate marketing; its brand is Buffett's reputation and the annual Omaha shareholder meeting ('Woodstock for Capitalists'). Subsidiaries (GEICO, Dairy Queen, Duracell) market independently.",
   "intel": "Watch insurance-pricing cycles, interest rates (which determine returns on the cash pile), and equity valuations. The strategic question of the decade is how Abel deploys ~US$400B and whether the post-Buffett premium holds.",
   "update": "First full year under CEO Greg Abel; record cash awaiting deployment, steady operating-earnings growth, no dividend, continued buybacks when shares trade below intrinsic value."
  }
 }
};
