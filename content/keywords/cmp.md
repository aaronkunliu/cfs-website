CMP (Chemical Mechanical Planarization/Polishing) is a critical process in semiconductor fabrication that combines chemical reactions with mechanical abrasion to achieve atomically flat wafer surfaces. This process is essential for advanced lithography and multilayer interconnect structures.



Fundamental Principle

CMP operates through a synergistic mechanism where chemistry and mechanics work together:

- The wafer is held face-down by a carrier head
- Pressed against a rotating polyurethane pad
- Slurry flows between the wafer and pad interface
- Chemical reactions form a softer modified layer
- Mechanical abrasion removes the modified layer

The Preston Equation

The material removal rate (MRR) is governed by the Preston Equation:

$$
\text{MRR} = K_p \times P \times V
$$

Where:

- $\text{MRR}$ = Material Removal Rate $\left[\frac{\text{nm}}{\mathrm{min}}\right]$
- $K_p$ = Preston coefficient (process-specific constant)
- $P$ = Applied pressure $\left[\frac{\text{N}}{\text{m}^2}\right]$
- $V$ = Relative velocity $\left[\frac{\text{m}}{\text{s}}\right]$

Enhanced Preston Model

For more accurate modeling, the modified Preston equation includes additional terms:

$$
\text{MRR} = K_p \times P^{\alpha} \times V^{\beta} \times f(T, C)
$$

Where:

- $\alpha$ = Pressure exponent (typically $0.8 - 1.2$)
- $\beta$ = Velocity exponent (typically $0.8 - 1.0$)
- $f(T, C)$ = Function of temperature $T$ and slurry concentration $C$



Hardware Components

Polishing Pad

| Property | Hard Pad | Soft Pad |
|----------|----------|----------|
| Material | Dense polyurethane | Porous polyurethane |
| Hardness | Shore D 50-70 | Shore A 40-60 |
| Planarization | Better | Moderate |
| Uniformity | Moderate | Better |
| Applications | Oxide CMP | Cu CMP final polish |

Pad surface texture parameters:

- Pore density: $\rho_{\text{pore}} \approx 10^3 - 10^4 \text{ pores/cm}^2$
- Groove pitch: $p_g = 1.0 - 3.0 \text{ mm}$
- Groove depth: $d_g = 0.3 - 0.8 \text{ mm}$

Slurry Composition

Oxide CMP Slurry

- Abrasive particles: $\text{SiO}_2$ or $\text{CeO}_2$ (ceria)
- Particle size: $d_p = 50 - 200 \text{ nm}$
- pH range: $10 - 11$ (alkaline)
- Solid loading: $10 - 30 \text{ wt\%}$

Copper CMP Slurry

- Oxidizer: $\text{H}_2\text{O}_2$ (hydrogen peroxide)
  
  $$
  \text{Cu} + \text{H}_2\text{O}_2 \rightarrow \text{CuO} + \text{H}_2\text{O}
  $$

- Complexing agent: Glycine or citric acid
  
  $$
  \text{CuO} + 2\text{H}^+ + \text{L}^{2-} \rightarrow \text{Cu-L} + \text{H}_2\text{O}
  $$

- Corrosion inhibitor: Benzotriazole (BTA)
  
  $$
  \text{Cu} + \text{BTA} \rightarrow \text{Cu-BTA}_{\text{film}}
  $$

Carrier Head

Modern carrier heads feature multi-zone pressure control:

- Zone 1 (Center): $P_1$
- Zone 2 (Inner ring): $P_2$
- Zone 3 (Middle ring): $P_3$
- Zone 4 (Outer ring): $P_4$
- Zone 5 (Retaining ring): $P_5$

Pressure relationship for uniform removal:

$$
\sum_{i=1}^{n} P_i \cdot A_i = F_{\text{total}}
$$

Where:

- $A_i$ = Area of zone $i$
- $F_{\text{total}}$ = Total applied force



CMP Applications

Shallow Trench Isolation (STI) CMP

Purpose: Remove excess oxide fill over isolation trenches

Key requirements:

- Selectivity: $\frac{R_{\text{oxide}}}{R_{\text{nitride}}} > 50:1$
- Removal rate: $R_{\text{oxide}} \approx 200 - 400 \text{ nm/min}$
- WIWNU: $< 3\%$

Chemical reaction with ceria slurry:

$$
\text{SiO}_2 + \text{Ce}^{4+} \rightarrow \text{Ce-O-Si} \text{ (surface complex)}
$$

Copper Damascene CMP

Three-step process:

1. Step 1 - Bulk Cu removal
   - Rate: $R_{\text{Cu}} \approx 500 - 800 \text{ nm/min}$
   - Selectivity: $\text{Cu}:\text{Barrier} > 100:1$

2. Step 2 - Cu clearing
   - Rate: $R_{\text{Cu}} \approx 100 - 200 \text{ nm/min}$
   - High planarity requirement

3. Step 3 - Barrier removal
   - Materials: $\text{Ta}$, $\text{TaN}$, $\text{TiN}$
   - Rate: $R_{\text{barrier}} \approx 50 - 100 \text{ nm/min}$

Tungsten CMP

Chemical mechanism:

$$
\text{W} + 3\text{H}_2\text{O}_2 \rightarrow \text{WO}_3 + 3\text{H}_2\text{O}
$$

$$
\text{WO}_3 + \text{mechanical abrasion} \rightarrow \text{removal}
$$



Pattern Effects and Challenges

Dishing

Definition: Concave surface formation in wide metal features

Dishing depth estimation:

$$
D_{\text{dish}} = K \times \frac{w^2}{H_{\text{pad}}} \times \Delta P
$$

Where:

- $w$ = Feature width
- $H_{\text{pad}}$ = Pad hardness
- $\Delta P$ = Local pressure differential
- $K$ = Empirical constant

Erosion

Definition: Dielectric loss in dense pattern areas

Erosion model:

$$
E = E_0 \times \left(\frac{\rho_{\text{metal}}}{1 - \rho_{\text{metal}}}\right)^n
$$

Where:

- $E_0$ = Base erosion rate
- $\rho_{\text{metal}}$ = Metal pattern density
- $n$ = Pattern sensitivity factor ($\approx 0.5 - 1.0$)

Pattern Density Effect

The effective removal rate varies with local pattern density:

$$
R_{\text{eff}}(\rho) = R_0 \times \left[1 - \alpha \times (\rho - \rho_0)\right]
$$

Where:

- $R_0$ = Nominal removal rate
- $\rho$ = Local pattern density
- $\rho_0$ = Reference density
- $\alpha$ = Density sensitivity coefficient



Process Control and Metrology

Endpoint Detection Methods

| Method | Principle | Application |
|--------|-----------|-------------|
| Motor current | Friction change | Metal CMP |
| Optical | Reflectance change | Oxide CMP |
| Eddy current | Conductivity | Cu thickness |
| Acoustic | Sound frequency | General |

Optical Endpoint Detection

Reflectance for thin film:

$$
R = \left|\frac{r_1 + r_2 e^{-2i\phi}}{1 + r_1 r_2 e^{-2i\phi}}\right|^2
$$

Where:

- $r_1$, $r_2$ = Fresnel reflection coefficients
- $\phi = \frac{2\pi n d}{\lambda}$ = Phase shift
- $n$ = Refractive index
- $d$ = Film thickness
- $\lambda$ = Wavelength

Within-Wafer Non-Uniformity (WIWNU)

$$
\text{WIWNU} (\%) = \frac{\sigma}{\bar{x}} \times 100
$$

Where:

- $\sigma$ = Standard deviation of thickness
- $\bar{x}$ = Mean thickness

Target specification: WIWNU $< 3\%$



Advanced CMP Topics

Contact Mechanics Model

Hertzian contact pressure between abrasive and wafer:

$$
P_{\text{contact}} = \frac{3F}{2\pi a^2}
$$

Where:

- $F$ = Applied force per particle
- $a$ = Contact radius

Contact radius:

$$
a = \left(\frac{3FR}{4E^*}\right)^{1/3}
$$

Where:

- $R$ = Particle radius
- $E^*$ = Reduced elastic modulus

$$
\frac{1}{E^*} = \frac{1-\nu_1^2}{E_1} + \frac{1-\nu_2^2}{E_2}
$$

Stribeck Curve Analysis

CMP operates in different lubrication regimes characterized by the Sommerfeld number:

$$
S = \frac{\eta V}{P \cdot h}
$$

Where:

- $\eta$ = Slurry viscosity
- $V$ = Relative velocity
- $P$ = Applied pressure
- $h$ = Film thickness

Regimes:

- $S < 10^{-5}$: Boundary lubrication (direct contact)
- $10^{-5} < S < 10^{-3}$: Mixed lubrication
- $S > 10^{-3}$: Hydrodynamic lubrication

Chemical Reaction Kinetics

First-order surface reaction rate:

$$
\frac{d[\text{surface}]}{dt} = -k \times [\text{reactant}] \times [\text{surface}]
$$

Temperature dependence (Arrhenius equation):

$$
k = A \cdot \exp\left(-\frac{E_a}{RT}\right)
$$

Where:

- $A$ = Pre-exponential factor
- $E_a$ = Activation energy
- $R$ = Gas constant (8.314 J/(mol·K))
- $T$ = Temperature (K)



Process Parameters Summary

Typical Operating Conditions

| Parameter | Oxide CMP | Cu CMP | W CMP |
|-----------|-----------|--------|-------|
| Pressure | 2-4 psi | 1-3 psi | 3-6 psi |
| Platen speed | 60-100 rpm | 40-80 rpm | 60-100 rpm |
| Head speed | 60-100 rpm | 40-80 rpm | 60-100 rpm |
| Slurry flow | 150-300 mL/min | 200-400 mL/min | 150-300 mL/min |
| Temperature | 20-40°C | 15-30°C | 20-40°C |

Performance Metrics

- Removal rate: $R \text{ [nm/min]}$
- Within-wafer non-uniformity: WIWNU $[\%]$
- Dishing: $D_{\text{dish}} \text{ [nm]}$
- Erosion: $E \text{ [nm]}$
- Defect density: $D_0 \text{ [defects/cm}^2]$
- Selectivity: $S = \frac{R_A}{R_B}$


Environmental and Cost Factors

Consumables Cost Model

Total CMP cost per wafer:

$$
C_{\text{total}} = C_{\text{slurry}} + C_{\text{pad}} + C_{\text{conditioner}} + C_{\text{labor}} + C_{\text{equipment}}
$$

Slurry cost:

$$
C_{\text{slurry}} = Q_{\text{flow}} \times t_{\text{polish}} \times P_{\text{slurry}}
$$

Where:

- $Q_{\text{flow}}=\text{Flow rate}\,[\mathrm{mL/min}]$
- $t_{\text{polish}}=\text{Polish time}\,[\mathrm{min}]$
- $P_{\text{slurry}}=\text{Slurry price}\,[\text{USD}/\mathrm{mL}]$