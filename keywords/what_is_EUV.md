EUV: Extreme Ultraviolet Lithography



EUV (Extreme Ultraviolet Lithography) is a next-generation semiconductor manufacturing technology that uses extreme ultraviolet light with a wavelength of 13.5 nm to pattern nanoscale features on silicon wafers.



Fundamental Physics

Wavelength and Resolution

The resolution limit in optical lithography is governed by the Rayleigh criterion:

$$
R = k_1 \cdot \frac{\lambda}{NA}
$$

Where:
- $R$ = minimum resolvable feature size (nm)
- $k_1$ = process-dependent coefficient (typically $0.25 - 0.5$)
- $\lambda$ = wavelength of light (nm)
- $NA$ = numerical aperture of the optical system

Wavelength Comparison

| Technology | Wavelength ($\lambda$) | Ratio to EUV |
|------------|------------------------|--------------|
| DUV (KrF)  | $248 \text{ nm}$       | $18.4\times$ |
| DUV (ArF)  | $193 \text{ nm}$       | $14.3\times$ |
|   EUV      | $13.5 \text{ nm}$      | $1\times$    |

Depth of Focus

The depth of focus (DOF) is critical for process control:

$$
DOF = k_2 \cdot \frac{\lambda}{NA^2}
$$

Where $k_2$ is another process-dependent factor.



EUV Light Source

Laser-Produced Plasma (LPP) Method

EUV light is generated through a Laser-Produced Plasma (LPP) process:


┌─────────────────────────────────────────────────────────┐
│                   EUV Light Generation                  │
├─────────────────────────────────────────────────────────┤
│  1. Tin (Sn) droplets → 25 μm diameter                  │
│  2. Droplet velocity → 70 m/s                           │
│  3. CO₂ laser power → ~20-30 kW                         │
│  4. Plasma temperature → ~500,000°C                     │
│  5. Repetition rate → 50,000 Hz                         │
└─────────────────────────────────────────────────────────┘


Conversion Efficiency

The conversion efficiency ($CE$) from laser power to EUV power:

$$
CE = \frac{P_{EUV}}{P_{laser}} \times 100\%
$$

Typical values:
- Current systems: $CE \approx 5-6\%$
- Target EUV power at source: $P_{EUV} \geq 500 \text{ W}$

Tin Droplet Dynamics

The droplet generation follows:

$$
f = \frac{v}{d}
$$

Where:
- $f$ = droplet frequency (Hz)
- $v$ = droplet velocity ($\text{m/s}$)
- $d$ = droplet spacing ($\text{m}$)



Optical System

Reflective Optics Requirement

EUV is absorbed by all materials, requiring **reflective optics** instead of refractive lenses.

Absorption coefficient in materials:

$$
I(x) = I_0 \cdot e^{-\alpha x}
$$

Where:
- $I(x)$ = intensity at depth $x$
- $I_0$ = initial intensity
- $\alpha$ = absorption coefficient ($\text{nm}^{-1}$)

Multilayer Mirror (MLM) Design

Bragg reflection condition for multilayer mirrors:

$$
m\lambda = 2d\sin\theta
$$

Where:
- $m$ = diffraction order (integer)
- $\lambda = 13.5 \text{ nm}$
- $d$ = bilayer period thickness
- $\theta$ = angle of incidence

Mirror Stack Composition:

- Material pair: Molybdenum (Mo) / Silicon (Si)
- Number of bilayers: $N \approx 40-50$
- Bilayer period: $d \approx 6.9 \text{ nm}$
- Mo layer thickness: $\approx 2.8 \text{ nm}$
- Si layer thickness: $\approx 4.1 \text{ nm}$

Reflectivity Calculation

Peak reflectivity for $N$ bilayers:

$$
R_{peak} \approx \tanh^2\left(\frac{N \cdot \Delta n \cdot \pi}{\lambda / d}\right)
$$

Practical single-mirror reflectivity: $R \approx 67-70\%$

System Transmission

With $n$ mirrors in the optical path:

$$
T_{total} = \prod_{i=1}^{n} R_i = R^n
$$

For a typical 6-mirror system with $R = 0.68$:

$$
T_{total} = (0.68)^6 \approx 0.099 \approx 10\%
$$



Specifications

EUV Scanner Specifications


┌────────────────────────────────────────────────────────────┐
│                   EUV Scanner Specifications               │
├──────────────────────────┬─────────────────────────────────┤
│ Parameter                │ Value                           │
├──────────────────────────┼─────────────────────────────────┤
│ Wavelength               │ 13.5 nm                         │
│ Numerical Aperture (NA)  │ 0.33                            │
│ Resolution               │ < 13 nm (half-pitch)            │
│ Throughput               │ > 160 wafers/hour               │
│ Overlay                  │ < 1.4 nm                        │
│ Source Power             │ ≥ 500 W                         │
│ Machine Weight           │ ~180 tons                       │
│ Power Consumption        │ ~1 MW                           │
│ Price                    │ $150-200 million                │
└──────────────────────────┴─────────────────────────────────┘


High-NA EUV (Next Generation)

ASML TWINSCAN EXE:5000 Series:

| Parameter | Standard EUV | High-NA EUV |
|-----------|--------------|-------------|
| NA        | $0.33$       | $0.55$      |
| Resolution| $\sim13$ nm  | $\sim8$ nm  |
| Price     | &#36;150-200M    | &#36;350M+      |

Resolution improvement factor:

$$
\frac{R_{standard}}{R_{High-NA}} = \frac{NA_{High-NA}}{NA_{standard}} = \frac{0.55}{0.33} \approx 1.67
$$



Process Nodes Enabled

Technology Node Progression


Timeline of EUV Adoption:
─────────────────────────────────────────────────────────────
2019    │ 7nm (N7+)     │ Foundry B, Samsung    │ Single EUV layer
2020    │ 5nm (N5)      │ Foundry B, Samsung    │ ~14 EUV layers
2022    │ 3nm (N3)      │ Foundry B, Samsung    │ ~20+ EUV layers
2024    │ 2nm (N2)      │ Intel, Foundry B      │ High-NA EUV
2025+   │ A14/1.4nm     │ Foundry B             │ High-NA EUV
─────────────────────────────────────────────────────────────


Transistor Density

Transistor density scaling:

$$
D_n = D_0 \cdot S^{2n}
$$

Where:
- $D_n$ = density at node $n$
- $D_0$ = reference density
- $S$ = scaling factor per node ($\approx 0.7$ linear, $\approx 0.5$ area)



Challenges

Stochastic Effects

At EUV wavelengths, photon shot noise becomes significant:

$$
SNR = \frac{N}{\sqrt{N}} = \sqrt{N}
$$

Where $N$ = number of photons per pixel.

Line Edge Roughness (LER):

$$
LER \propto \frac{1}{\sqrt{Dose}}
$$

Photoresist Requirements

Resist sensitivity (dose-to-clear):

$$
E_0 \approx 20-40 \text{ mJ/cm}^2
$$

Resolution-Line Edge Roughness-Sensitivity (RLS) Trade-off:

$$
Z = R^3 \cdot L^2 \cdot S
$$

Where $Z$ is a figure of merit (lower is better).

Mask Defect Density

Critical defect density requirement:

$$
D_0 < 0.001 \text{ defects/cm}^2
$$

For killer defects larger than:

$$
d_{defect} > \frac{\lambda}{4 \cdot NA} \approx 10 \text{ nm}
$$



Economic Considerations

Cost of Ownership (CoO)

$$
CoO = \frac{C_{tool} + C_{maintenance} + C_{consumables}}{N_{wafers} \cdot Y}
$$

Where:
- $C_{tool}$ = tool acquisition cost
- $C_{maintenance}$ = annual maintenance
- $C_{consumables}$ = masks, resists, etc.
- $N_{wafers}$ = wafers processed annually
- $Y$ = yield

Cost per Wafer Layer

Approximate cost comparison:

| Technology | Cost per Layer |
|------------|----------------|
| 193i (single) | &#36;15-25 |
| 193i (quad-patterning) | &#36;60-100 |
| EUV (single) | &#36;75-100 |

Break-even point: EUV becomes economical when:

$$
C_{EUV} < n \cdot C_{193i}
$$

Where $n \geq 3$ patterning steps.



Components Summary

System Block Diagram


┌─────────────────────────────────────────────────────────────────┐
│                      EUV Lithography System                     │
│                                                                 │
│   ┌──────────┐    ┌──────────┐    ┌──────────┐    ┌──────────┐  │
│   │   Tin    │───▶│  Laser   │───▶│  Plasma  │───▶│   EUV    │  │
│   │ Droplet  │    │  System  │    │          │    │  Light   │  │
│   │Generator │    │ (CO₂)    │    │(500,000K)│    │ (13.5nm) │  │
│   └──────────┘    └──────────┘    └──────────┘    └────┬─────┘  │
│                                                        │        │
│                                                        ▼        │
│   ┌──────────┐    ┌──────────┐    ┌──────────┐    ┌──────────┐  │
│   │  Wafer   │◀───│Projection│◀───│   Mask   │◀───│Collector │  │
│   │  Stage   │    │  Optics  │    │(Reticle) │    │  Optics  │  │
│   └──────────┘    └──────────┘    └──────────┘    └──────────┘  │
│                                                                 │
│   All in HIGH VACUUM (~10⁻² Pa)                                 │
└─────────────────────────────────────────────────────────────────┘


Critical Specifications Summary

- Wavelength: $\lambda = 13.5 \text{ nm}$
- Photon energy:** $E = \frac{hc}{\lambda} = \frac{6.626 \times 10^{-34} \cdot 3 \times 10^8}{13.5 \times 10^{-9}} \approx 92 \text{ eV}$
- Numerical aperture:** $NA = 0.33$ (standard), $0.55$ (High-NA)
- Resolution: $R_{min} \approx k_1 \cdot \frac{13.5}{0.33} \approx 10-13 \text{ nm}$
- Vacuum requirement: $P < 10^{-2} \text{ Pa}$



Geopolitical Significance

Supply Chain Concentration


┌────────────────────────────────────────────────────────┐
│              EUV Supply Chain Chokepoints              │
├────────────────────────────────────────────────────────┤
│  ASML (Netherlands)     │ Sole EUV system integrator   │
│  Zeiss (Germany)        │ EUV optics (mirrors)         │
│  Cymer/ASML (USA)       │ Light source technology      │
│  Hamamatsu (Japan)      │ Sensors and detectors        │
│  Applied Materials (USA)│ Mask inspection              │
└────────────────────────────────────────────────────────┘


Countries:
- United States 
- Taiwan 
- South Korea 
- Japan 
- European Union 


Future Roadmap

Technology Evolution

$$
\text{Resolution Roadmap: } R_n = R_0 \cdot (0.7)^n
$$

| Year | Technology | Resolution Target |
|------|------------|-------------------|
| 2024 | High-NA EUV | $\sim 8 \text{ nm}$ |
| 2027 | Hyper-NA EUV | $\sim 5 \text{ nm}$ |
| 2030+ | Beyond EUV | $< 3 \text{ nm}$ |

Potential Successors

- Hyper-NA EUV: $NA > 0.7$
- Multi-beam e-beam: For mask writing
- Directed self-assembly (DSA): Complementary patterning
- Nanoimprint lithography (NIL): Alternative approach



Further Research

1. Technical Documentation
2. Advanced Lithography Proceedings
3. Semiconductor Manufacturing
4. Roadmap Publications