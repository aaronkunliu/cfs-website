  Plasma Physics and Etching Mathematics Modeling



 

  1. Plasma Fundamentals in Semiconductor Processing

   1.1 The Non-Equilibrium Plasma State

Semiconductor processing utilizes  low-temperature plasmas  (also called "cold plasmas" or "non-equilibrium plasmas") characterized by the following parameters:

| Parameter | Symbol | Typical Range |
|-----------|--------|---------------|
| Electron temperature | $T_e$ | 1–10 eV (10,000–100,000 K) |
| Ion/neutral temperature | $T_i$, $T_n$ | 300–1000 K |
| Electron density | $n_e$ | $10^{9}$–$10^{12}$ cm$^{-3}$ |
| Operating pressure | $P$ | 1 mTorr – 1 Torr |

This  thermal non-equilibrium  ($T_e \gg T_i$) is essential because:

- Hot electrons drive ionization and dissociation reactions
- Cool ions/neutrals keep the substrate at manageable temperatures
- Device structures are preserved during processing

   1.2 Plasma Generation Mechanisms

Common plasma sources in semiconductor manufacturing:

-  Capacitively Coupled Plasma (CCP) : RF power applied between parallel plate electrodes
-  Inductively Coupled Plasma (ICP) : RF power delivered through inductive coils
-  Electron Cyclotron Resonance (ECR) : Microwave power combined with magnetic field
-  Helicon Sources : Whistler wave propagation in magnetized plasma
-  Transformer Coupled Plasma (TCP) : Variant of ICP with planar coil geometry

   1.3 Governing Equations of Plasma Transport

   1.3.1 Boltzmann Transport Equation

The foundational equation describing particle distribution functions:

$$
\frac{\partial f}{\partial t} + \mathbf{v} \cdot \nabla f + \frac{\mathbf{F}}{m} \cdot \nabla_v f = \left(\frac{\partial f}{\partial t}\right)_{\text{coll}}
$$

where:

- $f(\mathbf{r}, \mathbf{v}, t)$ = velocity distribution function
- $\mathbf{v}$ = particle velocity
- $\mathbf{F}$ = external force (electromagnetic)
- $m$ = particle mass
- RHS = collision integral

   1.3.2 Species Continuity Equation

For species $s$:

$$
\frac{\partial n_s}{\partial t} + \nabla \cdot \boldsymbol{\Gamma}_s = S_s
$$

where:

- $n_s$ = species number density [cm$^{-3}$]
- $\boldsymbol{\Gamma}_s$ = particle flux [cm$^{-2}$s$^{-1}$]
- $S_s$ = volumetric source/sink term (generation - loss)

   1.3.3 Momentum Conservation Equation

$$
m_s n_s \left(\frac{\partial \mathbf{u}_s}{\partial t} + \mathbf{u}_s \cdot \nabla \mathbf{u}_s\right) = q_s n_s (\mathbf{E} + \mathbf{u}_s \times \mathbf{B}) - \nabla p_s - m_s n_s \nu_c \mathbf{u}_s + \mathbf{R}_s
$$

where:

- $\mathbf{u}_s$ = drift velocity
- $q_s$ = charge
- $\mathbf{E}$, $\mathbf{B}$ = electric and magnetic fields
- $p_s$ = partial pressure
- $\nu_c$ = collision frequency
- $\mathbf{R}_s$ = momentum transfer from other species

   1.3.4 Poisson's Equation

Self-consistent electric field:

$$
\nabla^2 \phi = -\frac{\rho}{\varepsilon_0} = -\frac{e(n_i - n_e)}{\varepsilon_0}
$$

where:

- $\phi$ = electrostatic potential [V]
- $\rho$ = charge density [C/m$^3$]
- $\varepsilon_0$ = permittivity of free space = $8.854 \times 10^{-12}$ F/m
- $e$ = elementary charge = $1.602 \times 10^{-19}$ C

   1.4 Electron Energy Distribution Function (EEDF)

The EEDF $f(\varepsilon)$ determines reaction rate coefficients. Common approximations:

 Maxwellian Distribution: 

$$
f(\varepsilon) = \frac{2\pi n_e}{(\pi k_B T_e)^{3/2}} \sqrt{\varepsilon} \exp\left(-\frac{\varepsilon}{k_B T_e}\right)
$$

 Druyvesteyn Distribution: 

$$
f(\varepsilon) \propto \sqrt{\varepsilon} \exp\left[-0.55\left(\frac{\varepsilon}{k_B T_e}\right)^2\right]
$$

The Druyvesteyn distribution has a depleted high-energy tail compared to Maxwellian, typical in high-pressure plasmas.

   1.5 Reaction Rate Coefficients

The rate coefficient for electron-impact reactions:

$$
k = \int_0^\infty \sigma(\varepsilon) \cdot v(\varepsilon) \cdot f(\varepsilon) \, d\varepsilon
$$

where:

- $\sigma(\varepsilon)$ = energy-dependent cross-section [cm$^2$]
- $v(\varepsilon) = \sqrt{2\varepsilon/m_e}$ = electron velocity [cm/s]
- $f(\varepsilon)$ = normalized EEDF



  2. Sheath Physics: The Critical Interface

The  plasma sheath  is the non-neutral transition region between bulk plasma and any surface. It determines:

- Ion bombardment energy
- Ion angular distribution
- Etching anisotropy

   2.1 Sheath Formation

At steady state, the electron flux to the wall must equal the ion flux (floating condition):

$$
\Gamma_e = \Gamma_i
$$

Since electrons are faster, a retarding potential develops:

$$
V_f \approx -\frac{k_B T_e}{2e} \ln\left(\frac{m_i}{2\pi m_e}\right) \approx -4.7 \frac{T_e}{e} \quad \text{(for Ar)}
$$

   2.2 Bohm Criterion

Ions must reach the sheath edge with at least the  Bohm velocity :

$$
u_B = \sqrt{\frac{k_B T_e}{M_i}}
$$

This criterion ensures:

- Monotonically decreasing potential in the sheath
- Stable sheath structure
- Supersonic ion flow into sheath

For argon at $T_e = 3$ eV:

$$
u_B = \sqrt{\frac{3 \times 1.602 \times 10^{-19}}{40 \times 1.66 \times 10^{-27}}} \approx 2.7 \times 10^3 \text{ m/s}
$$

   2.3 Debye Length

The characteristic shielding length:

$$
\lambda_D = \sqrt{\frac{\varepsilon_0 k_B T_e}{n_e e^2}} = 743 \sqrt{\frac{T_e [\text{eV}]}{n_e [\text{cm}^{-3}]}} \text{ cm}
$$

Typical values:

- $T_e = 3$ eV, $n_e = 10^{10}$ cm$^{-3}$ → $\lambda_D \approx 129$ μm
- $T_e = 3$ eV, $n_e = 10^{11}$ cm$^{-3}$ → $\lambda_D \approx 41$ μm

   2.4 Sheath Thickness Models

 Matrix Sheath (high voltage, collisionless): 

$$
s = \frac{\sqrt{2}}{3} \lambda_D \left(\frac{2V_s}{T_e}\right)^{3/4}
$$

 Child-Langmuir Sheath: 

$$
s = \frac{2}{3} \lambda_D \left(\frac{2eV_s}{k_B T_e}\right)^{3/4}
$$

   2.5 Child-Langmuir Law

Space-charge-limited ion current density in a collisionless sheath:

$$
J_i = \frac{4\varepsilon_0}{9}\sqrt{\frac{2e}{M_i}} \cdot \frac{V_s^{3/2}}{s^2}
$$

where:

- $J_i$ = ion current density [A/m$^2$]
- $V_s$ = sheath voltage [V]
- $s$ = sheath thickness [m]

   2.6 Ion Energy Distribution Function (IEDF)

In DC sheaths, ions gain energy $eV_s$.

In  RF-biased sheaths , the IEDF becomes bimodal:

$$
E_{\text{ion}} \approx \overline{V_s} \pm \Delta V \cdot g(\omega \tau_i)
$$

where:

- $\overline{V_s}$ = time-averaged sheath voltage
- $\Delta V$ = RF amplitude
- $\omega$ = RF angular frequency
- $\tau_i$ = ion transit time through sheath
- $g(\omega \tau_i)$ = modulation function

 Limiting cases: 

- $\omega \tau_i \ll 1$ (low frequency): Ions respond to instantaneous field → broad IEDF
- $\omega \tau_i \gg 1$ (high frequency): Ions see time-averaged field → narrow IEDF

   2.7 Ion Angular Distribution Function (IADF)

At the wafer surface, the IADF is typically narrow:

$$
f(\theta) = \frac{1}{\sqrt{2\pi}\sigma_\theta} \exp\left(-\frac{\theta^2}{2\sigma_\theta^2}\right)
$$

where $\sigma_\theta \approx 2°$–$5°$ for typical process conditions.

The angular spread depends on:

- Ion temperature in the bulk plasma
- Sheath electric field strength
- Collisions in the sheath (at higher pressures)



  3. Etching Mechanisms and Mathematical Models

   3.1 Three Fundamental Etching Mechanisms

   3.1.1 Physical Sputtering

Pure momentum transfer from energetic ions to surface atoms.

 Sigmund Sputtering Yield: 

$$
Y = \frac{0.042 \cdot \alpha(M_2/M_1) \cdot S_n(E)}{U_0}
$$

where:

- $Y$ = sputter yield [atoms/ion]
- $\alpha$ = mass-dependent factor
- $M_1$, $M_2$ = projectile and target masses
- $S_n(E)$ = nuclear stopping power [eV·Å$^2$/atom]
- $U_0$ = surface binding energy [eV]

 Threshold Behavior: 

$$
Y(E) = A(E - E_{th})^n \quad \text{for } E > E_{th}
$$

where:

- $E_{th} \approx 20$–$50$ eV (material dependent)
- $n \approx 0.5$–$1.5$

 Angular Dependence: 

$$
Y(\theta) = \frac{Y(0)}{\cos^f(\theta)} \exp\left[-b\left(\frac{1}{\cos\theta} - 1\right)\right]
$$

with maximum yield typically at $\theta \approx 60°$–$70°$.

   3.1.2 Chemical Etching

Reactive species (radicals) react with surface atoms to form volatile products.

 Etch Rate: 

$$
\text{ER}_{\text{chem}} = \frac{\Gamma_{\text{radical}} \cdot S \cdot \nu}{\rho_{\text{solid}}}
$$

where:

- $\Gamma_{\text{radical}}$ = radical flux [cm$^{-2}$s$^{-1}$]
- $S$ = sticking coefficient (0–1)
- $\nu$ = reaction probability per adsorbed species
- $\rho_{\text{solid}}$ = atomic density of substrate [cm$^{-3}$]

 Temperature Dependence (Arrhenius): 

$$
k_{\text{react}} = A \exp\left(-\frac{E_a}{k_B T}\right)
$$

 Characteristics: 

- Isotropic (no preferential direction)
- Highly selective
- Temperature sensitive

   3.1.3 Ion-Enhanced Etching (RIE)

The  Coburn-Winters synergy effect : combined ion + neutral flux produces etch rates far exceeding the sum of individual contributions.

$$
\text{ER}_{\text{total}} \gg \text{ER}_{\text{ion}} + \text{ER}_{\text{chem}}
$$

 Physical Mechanisms: 

- Ion bombardment creates active surface sites
- Ion damage enhances chemical reactivity
- Ion impact induces desorption of etch products
- Surface cleaning removes passivation layers

   3.2 Comprehensive Etch Rate Model

 General Form: 

$$
\text{ER} = \frac{1}{\rho}\left[\Gamma_{\text{ion}} \cdot Y_{\text{eff}}(\theta, E) + \Gamma_{\text{neutral}} \cdot \beta(\theta) \cdot \theta_{\text{coverage}}\right]
$$

where:

- $\rho$ = substrate atomic density [atoms/cm$^3$]
- $\Gamma_{\text{ion}}$ = ion flux [ions/cm$^2$/s]
- $Y_{\text{eff}}$ = effective yield (includes chemical enhancement)
- $\Gamma_{\text{neutral}}$ = neutral radical flux
- $\beta$ = reaction probability
- $\theta_{\text{coverage}}$ = fractional surface coverage of reactive species

 Ion-Enhanced Yield Model: 

$$
Y_{\text{eff}} = Y_{\text{phys}} + Y_{\text{chem-enhanced}} \cdot \theta_{\text{coverage}}
$$

$$
Y_{\text{chem-enhanced}} = Y_0 \left(1 + \frac{\Gamma_{\text{neutral}}}{\Gamma_{\text{ion}}} \cdot \xi\right)
$$

where $\xi$ is the enhancement factor (typically 10–100).

   3.3 Surface Kinetics Models

   3.3.1 Langmuir-Hinshelwood Mechanism

Both reactants adsorbed on surface before reaction:

$$
\text{Rate} = k \cdot \theta_A \cdot \theta_B
$$

 Coverage Dynamics: 

$$
\frac{d\theta}{dt} = k_{\text{ads}} \cdot \Gamma \cdot (1-\theta) - k_{\text{des}} \cdot \theta - k_{\text{react}} \cdot \theta \cdot \Gamma_{\text{ion}}
$$

 Steady-State Coverage: 

$$
\theta_{\text{ss}} = \frac{k_{\text{ads}} \cdot \Gamma}{k_{\text{ads}} \cdot \Gamma + k_{\text{des}} + k_{\text{react}} \cdot \Gamma_{\text{ion}}}
$$

   3.3.2 Eley-Rideal Mechanism

Gas-phase species reacts directly with adsorbed species:

$$
\text{Rate} = k \cdot \theta_{\text{ads}} \cdot P_{\text{gas}}
$$

   3.3.3 Multi-Layer Kinetics Model

For fluorocarbon etching with polymer deposition:

$$
\frac{d\theta_{\text{CF}_x}}{dt} = k_1 \Gamma_{\text{CF}_x}(1-\theta) - k_2 \theta_{\text{CF}_x} \Gamma_{\text{ion}} - k_3 \theta_{\text{CF}_x} \Gamma_F
$$

$$
\frac{d\theta_F}{dt} = k_4 \Gamma_F (1-\theta) - k_5 \theta_F \Gamma_{\text{ion}}
$$



  4. Feature-Scale Profile Evolution

   4.1 Level Set Method

The surface is implicitly represented as the zero level set of a higher-dimensional function $\phi(\mathbf{x}, t)$:

$$
\Gamma(t) = \{\mathbf{x} : \phi(\mathbf{x}, t) = 0\}
$$

 Evolution Equation: 

$$
\frac{\partial \phi}{\partial t} + V_n |\nabla\phi| = 0
$$

where $V_n$ is the surface velocity in the normal direction.

 Advantages: 

- Handles topological changes naturally (merging, splitting)
- No explicit surface parameterization needed
- Extensible to 3D

 Reinitialization: 

Periodically solve:

$$
\frac{\partial \phi}{\partial \tau} = \text{sign}(\phi_0)(1 - |\nabla\phi|)
$$

to maintain $|\nabla\phi| = 1$ (signed distance function).

   4.2 Local Etch Rate Calculation

At each surface point, the etch rate depends on local fluxes:

$$
V_n(\mathbf{r}) = \frac{1}{\rho}\left[\Gamma_{\text{ion}}(\mathbf{r}) \cdot Y_{\text{eff}}(\mathbf{r}) + \Gamma_{\text{neutral}}(\mathbf{r}) \cdot \beta \cdot \theta(\mathbf{r})\right]
$$

   4.3 Visibility and Shadowing

The flux at a surface point depends on what directions are visible (not blocked by other surfaces):

$$
\Gamma(\mathbf{r}) = \int_{\Omega} f(\theta, \phi) \cdot \mathcal{V}(\mathbf{r}, \theta, \phi) \cdot \cos\theta \, d\Omega
$$

where:

- $f(\theta, \phi)$ = angular distribution of incoming particles
- $\mathcal{V}(\mathbf{r}, \theta, \phi)$ = visibility function:

$$
\mathcal{V}(\mathbf{r}, \theta, \phi) = 
\begin{cases}
1 & \text{if direction } (\theta, \phi) \text{ is unobstructed} \\
0 & \text{otherwise}
\end{cases}
$$

   4.4 Ion Flux Computation

 For directional ions with narrow IADF: 

$$
\Gamma_{\text{ion}}(\mathbf{r}) = \Gamma_0 \int_0^{\theta_{\max}} \int_0^{2\pi} f(\theta) \cdot \mathcal{V}(\mathbf{r}, \theta, \phi) \cdot \cos\theta \cdot \sin\theta \, d\phi \, d\theta
$$

 Simplified (perfectly vertical ions): 

$$
\Gamma_{\text{ion}}(\mathbf{r}) = \Gamma_0 \cdot \mathcal{V}(\mathbf{r}, 0, 0)
$$

   4.5 Neutral Flux in Features

Neutrals scatter diffusely from surfaces. The flux at point $\mathbf{r}$ includes:

-  Direct flux from plasma:  $\Gamma_{\text{direct}}$
-  Reflected flux from other surfaces:  $\Gamma_{\text{reflect}}$

$$
\Gamma_{\text{neutral}}(\mathbf{r}) = \Gamma_{\text{direct}}(\mathbf{r}) + \int_{\text{visible surfaces}} \frac{\Gamma_{\text{emit}}(\mathbf{r}') \cdot \cos\theta \cdot \cos\theta'}{\pi |\mathbf{r} - \mathbf{r}'|^2} \, dA'
$$

This is a  radiosity-type integral equation  that must be solved iteratively or using view factors.

   4.6 String Method

Alternative to level set for 2D profiles:

- Surface represented by connected points (nodes)
- Each node moves according to local etch rate
- Nodes added/removed to maintain resolution

 Node Evolution: 

$$
\frac{d\mathbf{r}_i}{dt} = V_n(\mathbf{r}_i) \cdot \hat{\mathbf{n}}_i
$$

where $\hat{\mathbf{n}}_i$ is the local surface normal at node $i$.



  5. Aspect Ratio Dependent Etching (ARDE)

Etch rate typically decreases with increasing aspect ratio $\text{AR} = H/W$ (depth/width).

   5.1 Causes of ARDE

-  Ion shadowing:  Geometric flux reduction
-  Neutral transport limitation:  Knudsen diffusion
-  Differential charging:  Ion trajectory distortion
-  Etch product redeposition 
-  Mask erosion effects 

   5.2 Ion Flux Reduction (Geometric Shadowing)

For a trench of width $W$ at depth $z$:

$$
\frac{\Gamma_{\text{ion}}(z)}{\Gamma_0} = \frac{1}{\pi} \int_{-W/2}^{W/2} \int_0^{\theta_{\max}(x)} f(\theta) \cos\theta \, d\theta \, dx
$$

 For narrow IADF and high AR: 

$$
\frac{\Gamma_{\text{ion,bottom}}}{\Gamma_0} \approx \frac{W^2}{(W^2 + 4z^2)} \approx \frac{1}{1 + 4\text{AR}^2}
$$

   5.3 Neutral Transport: Knudsen Diffusion

In the molecular flow regime (Kn $\gg$ 1, typical inside features):

 Transmission Probability (Clausing Factor): 

For a cylindrical tube of length $L$ and radius $r$:

$$
K = \frac{1}{1 + \frac{3L}{8r}} \xrightarrow{L \gg r} \frac{8r}{3L} = \frac{4}{3 \cdot \text{AR}}
$$

 Neutral Flux Attenuation: 

$$
\frac{\Gamma_{\text{neutral,bottom}}}{\Gamma_0} \approx \frac{1}{1 + \frac{3}{8}\text{AR}} \xrightarrow{\text{AR} \gg 1} \frac{8}{3 \cdot \text{AR}}
$$

For a trench (2D geometry), the coefficient differs:

$$
\frac{\Gamma_{\text{neutral}}}{\Gamma_0} \approx \frac{1}{1 + \frac{\text{AR}}{2}}
$$

   5.4 ARDE Model

Combining ion and neutral effects:

$$
\text{ER}(\text{AR}) = \text{ER}_0 \cdot \frac{a + b/\text{AR}^n}{1 + c \cdot \text{AR}^m}
$$

where $a$, $b$, $c$, $n$, $m$ are fitting parameters.

 Simplified Empirical Form: 

$$
\text{ER}(\text{AR}) = \frac{\text{ER}_0}{1 + \alpha \cdot \text{AR}^\beta}
$$

with $\alpha$ and $\beta$ determined experimentally.

   5.5 Differential Charging

In insulating materials (SiO$_2$), different fluxes of electrons and ions cause charge buildup:

 Charge Balance: 

$$
\frac{\partial \sigma}{\partial t} = J_{\text{ion}} - J_e - J_{\text{SE}} - J_{\text{PE}}
$$

where:

- $\sigma$ = surface charge density
- $J_{\text{SE}}$ = secondary electron current
- $J_{\text{PE}}$ = photoelectron current

 Potential Distribution: 

$$
\nabla \cdot (\varepsilon \nabla \phi) = -\rho_{\text{deposited}}
$$

 Consequences: 

-  Notching:  Positive charge at trench bottom deflects ions into sidewalls
-  Twisting:  Asymmetric charging causes non-uniform etch
-  Bowing:  Enhanced sidewall etching from deflected ions



  6. Plasma Chemistry Example: Silicon Etching with Fluorine

   6.1 Common Fluorine Sources

- SF$_6$ (sulfur hexafluoride)
- CF$_4$ (tetrafluoromethane)
- NF$_3$ (nitrogen trifluoride)
- CHF$_3$, C$_4$F$_8$ (fluorocarbon gases for oxide etching)

   6.2 Key Electron-Impact Reactions

 Dissociation: 

$$
e + \text{SF}_6 \rightarrow \text{SF}_5 + \text{F} + e \quad (k \approx 10^{-9} \text{ cm}^3/\text{s at } T_e = 3 \text{ eV})
$$

$$
e + \text{CF}_4 \rightarrow \text{CF}_3 + \text{F} + e
$$

 Ionization: 

$$
e + \text{SF}_6 \rightarrow \text{SF}_5^+ + \text{F} + 2e
$$

$$
e + \text{SF}_6 \rightarrow \text{SF}_6^+ + 2e
$$

 Dissociative Attachment: 

$$
e + \text{SF}_6 \rightarrow \text{SF}_5^- + \text{F}
$$

$$
e + \text{SF}_6 \rightarrow \text{SF}_5 + \text{F}^-
$$

   6.3 Surface Reaction Mechanism

 Sequential Fluorination of Silicon: 

$$
\text{Si}_{\text{(s)}} + \text{F}_{\text{(g)}} \rightarrow \text{SiF}_{\text{(ads)}}
$$

$$
\text{SiF}_{\text{(ads)}} + \text{F}_{\text{(g)}} \rightarrow \text{SiF}_{2\text{(ads)}}
$$

$$
\text{SiF}_{2\text{(ads)}} + \text{F}_{\text{(g)}} \rightarrow \text{SiF}_{3\text{(ads)}}
$$

$$
\text{SiF}_{3\text{(ads)}} + \text{F}_{\text{(g)}} \rightarrow \text{SiF}_{4\text{(g)}} \uparrow
$$

The volatile SiF$_4$ desorbs, completing the etch cycle.

 Ion-Enhanced Desorption: 

$$
\text{SiF}_{x\text{(ads)}} + \text{ion}^+ \rightarrow \text{SiF}_{x\text{(g)}} \uparrow
$$

   6.4 Etch Rate Expression

$$
\text{ER}_{\text{Si}} = \frac{1}{\rho_{\text{Si}}} \left[ k_{\text{spon}} \Gamma_F \theta_F + Y_{\text{eff}} \Gamma_{\text{ion}} \theta_F + Y_{\text{phys}} \Gamma_{\text{ion}} (1 - \theta_F) \right]
$$

where:

- $\rho_{\text{Si}} = 5 \times 10^{22}$ atoms/cm$^3$
- $k_{\text{spon}}$ = spontaneous etch rate coefficient
- $\theta_F$ = fractional F coverage
- $Y_{\text{eff}}$ = ion-enhanced yield
- $Y_{\text{phys}}$ = physical sputter yield

   6.5 Rate Coefficient Temperature Dependence

$$
k(T_e) = \sigma_0 \cdot \sqrt{\frac{8 k_B T_e}{\pi m_e}} \cdot \exp\left(-\frac{E_{\text{threshold}}}{k_B T_e}\right)
$$

where:

- $\sigma_0$ = cross-section prefactor [cm$^2$]
- $E_{\text{threshold}}$ = activation energy for the reaction



  7. Reactor-Scale Modeling

   7.1 Global (0D) Model

Spatially averaged balance equations:

 Species Balance: 

$$
V \frac{dn_i}{dt} = V \sum_j R_{ij}(n, T_e) - n_i Q - \Gamma_i^{\text{wall}} \cdot A_{\text{wall}}
$$

where:

- $V$ = reactor volume
- $R_{ij}$ = reaction rate for species $i$ in reaction $j$
- $Q$ = volumetric gas flow rate
- $A_{\text{wall}}$ = wall surface area
- $\Gamma_i^{\text{wall}}$ = wall flux of species $i$

 Power Balance: 

$$
P_{\text{absorbed}} = P_{\text{elastic}} + P_{\text{excitation}} + P_{\text{ionization}} + P_{\text{wall}}
$$

 Electron Power Terms: 

$$
P_{\text{elastic}} = \sum_j n_e n_j k_{\text{el},j} \cdot \frac{3m_e}{M_j} \cdot \frac{3}{2} k_B T_e
$$

$$
P_{\text{ionization}} = \sum_j n_e n_j k_{\text{iz},j} \cdot E_{\text{iz},j}
$$

   7.2 1D/2D Fluid Models

 Drift-Diffusion Approximation: 

 Electron Flux: 

$$
\boldsymbol{\Gamma}_e = -\mu_e n_e \mathbf{E} - D_e \nabla n_e
$$

 Ion Flux: 

$$
\boldsymbol{\Gamma}_i = \mu_i n_i \mathbf{E} - D_i \nabla n_i
$$

 Mobility and Diffusion Relations: 

$$
\mu = \frac{e}{m \nu_m}, \quad D = \frac{k_B T}{m \nu_m}
$$

 Einstein Relation: 

$$
D = \frac{k_B T}{e} \mu
$$

   7.3 Ambipolar Diffusion

In quasi-neutral plasma ($n_e \approx n_i = n$):

$$
D_a \nabla^2 n + S - L = 0
$$

where the ambipolar diffusion coefficient:

$$
D_a = \frac{\mu_i D_e + \mu_e D_i}{\mu_i + \mu_e} \approx D_i \left(1 + \frac{T_e}{T_i}\right)
$$

   7.4 Electron Energy Equation

$$
\frac{\partial}{\partial t}\left(\frac{3}{2} n_e k_B T_e\right) + \nabla \cdot \mathbf{Q}_e = P_{\text{input}} - P_{\text{loss}}
$$

 Heat Flux: 

$$
\mathbf{Q}_e = \frac{5}{2} k_B T_e \boldsymbol{\Gamma}_e - \kappa_e \nabla T_e
$$



  8. Key Dimensionless Parameters

| Parameter | Definition | Physical Interpretation |
|-----------|------------|------------------------|
|  Knudsen Number  | $\text{Kn} = \frac{\lambda}{L}$ | Mean free path / characteristic length |
|  Damköhler Number  | $\text{Da} = \frac{k \cdot \tau}{\text{transport time}}$ | Reaction rate / transport rate |
|  Sticking Coefficient  | $S = \frac{\text{adsorbed}}{\text{incident}}$ | Surface reactivity |
|  Selectivity  | $\mathcal{S} = \frac{\text{ER}_{\text{target}}}{\text{ER}_{\text{mask}}}$ | Relative etch rates |
|  Anisotropy  | $A = 1 - \frac{\text{ER}_{\text{lateral}}}{\text{ER}_{\text{vertical}}}$ | Directionality (1 = perfect anisotropy) |

   8.1 Knudsen Number Regimes

- $\text{Kn} \ll 1$: Continuum flow (Navier-Stokes)
- $\text{Kn} \sim 1$: Transition regime
- $\text{Kn} \gg 1$: Free molecular flow (Knudsen transport)

Inside high-AR features: $\text{Kn} \gg 1$ (molecular flow dominates)

   8.2 Damköhler Number Interpretation

- $\text{Da} \ll 1$: Reaction-limited (uniform concentration in feature)
- $\text{Da} \gg 1$: Transport-limited (strong concentration gradients)



  9. Advanced Topics

   9.1 Atomic Layer Etching (ALE)

Self-limiting process with two sequential half-reactions:

 Cycle: 

1.  Modification Step:  Surface reacts with gas A, saturates at ~1 monolayer
   
   $$
   \theta_{\text{mod}}(t) = \theta_{\text{sat}} \left(1 - e^{-k_{\text{ads}} \Gamma_A t}\right)
   $$

2.  Removal Step:  Low-energy ions or gas B removes only the modified layer
   
   $$
   \text{EPC} = \theta_{\text{mod}} \cdot n_{\text{ML}} \approx 0.5\text{–}2 \text{ Å/cycle}
$$

 Characteristics: 

- Self-limiting: independent of flux variations
- Atomic-level precision
- Excellent uniformity
- Low damage

   9.2 High Aspect Ratio (HAR) Etching

Modern 3D NAND and DRAM require AR > 60:1, approaching 100:1.

 Critical Challenges: 

- Ion energy must overcome integrated stopping: $E_{\text{ion}} > \int_0^H dE/dx \, dz$
- Mask selectivity requirement: $\mathcal{S} > \text{AR} \times (\text{mask thickness ratio})^{-1}$
- Bow CD (critical dimension) control
- Twisting and distortion from charging

 HAR Etch Rate Model: 

$$
\text{ER}(z) = \text{ER}_0 \cdot \exp\left(-\frac{z}{z_c}\right) \cdot f_{\text{ion}}(z) \cdot f_{\text{neutral}}(z)
$$

where:

- $z_c$ = characteristic decay length
- $f_{\text{ion}}$ = ion flux factor
- $f_{\text{neutral}}$ = neutral transport factor

   9.3 Cryogenic Etching

Substrate cooling to $T \sim 100$–$170$ K:

 Benefits: 

- Reduced spontaneous chemical etching:
  
  $$
  \beta_{\text{chem}}(T) \propto \exp\left(-\frac{E_a}{k_B T}\right) \xrightarrow{T \downarrow} 0
  $$

- Enhanced sidewall passivation (condensation of inhibitor species)
- Near-vertical profiles
- Reduced mask erosion

 Passivation Mechanism: 

$$
\theta_{\text{pass}} = \frac{P \cdot s_{\text{pass}}}{P \cdot s_{\text{pass}} + \Gamma_{\text{ion}} \cdot Y_{\text{removal}}}
$$

At low $T$, $s_{\text{pass}} \uparrow$ → sidewall protection.

   9.4 Pulsed Plasma Processing

Modulating plasma on/off or power levels:

 Duty Cycle: 

$$
D = \frac{t_{\text{on}}}{t_{\text{on}} + t_{\text{off}}}
$$

 Time-Averaged Quantities: 

During plasma-on: High $T_e$, active chemistry

During plasma-off: $T_e \rightarrow 0$, negative ions form, radicals persist

 Benefits: 

- EEDF control
- Reduced charging damage
- Selective chemistry enhancement
- Lower ion bombardment damage



  10. Computational Methods

   10.1 Particle-in-Cell with Monte Carlo Collisions (PIC-MCC)

 Algorithm: 

1. Solve Poisson's equation for electric field
2. Push particles using Newton's equations:
   
   $$
   \frac{d\mathbf{v}}{dt} = \frac{q}{m}(\mathbf{E} + \mathbf{v} \times \mathbf{B})
   $$
   
   $$
   \frac{d\mathbf{x}}{dt} = \mathbf{v}
   $$

3. Weight particles to grid for charge density
4. Handle collisions via Monte Carlo sampling:
   
   $$
   P_{\text{coll}} = 1 - \exp(-n \sigma v \Delta t)
   $$

5. Apply boundary conditions
6. Repeat

 Advantages: 

- Kinetic accuracy (captures non-Maxwellian distributions)
- Self-consistent fields
- Handles sheaths naturally

 Limitations: 

- Computationally expensive
- Statistical noise

   10.2 Hybrid Methods

-  Fluid electrons:  Fast, efficient for bulk plasma
-  Kinetic ions:  Accurate IEDF in sheath
-  Monte Carlo neutrals:  Transport in features

   10.3 Feature-Scale Methods

| Method | Advantages | Limitations |
|--------|------------|-------------|
| Level Set | Handles topology changes | Requires reinitialization |
| String/Cell | Simple implementation | Difficult in 3D |
| Monte Carlo | Physical accuracy | Slow, noisy |
| Ray Tracing | Fast for ions | Less accurate for neutrals |

   10.4 Multi-Scale Coupling

 Hierarchy: 

1.  Reactor Scale  ($\sim$ cm): Species densities, fluxes at wafer
2.  Feature Scale  ($\sim$ μm–nm): Profile evolution
3.  Atomic Scale  ($\sim$ Å): Surface reaction dynamics

 Coupling Strategy: 

- Reactor model provides boundary conditions: $\Gamma_{\text{ion}}$, $\Gamma_{\text{neutral}}$, IEDF, IADF
- Feature model evolves profile
- Surface kinetics provides local etch rates
- Feedback: loading effects modify reactor conditions



  11. Summary of Key Equations

   11.1 Plasma Physics

| Equation | Expression |
|----------|------------|
| Debye Length | $\lambda_D = \sqrt{\frac{\varepsilon_0 k_B T_e}{n_e e^2}}$ |
| Bohm Velocity | $u_B = \sqrt{\frac{k_B T_e}{M_i}}$ |
| Child-Langmuir | $J_i = \frac{4\varepsilon_0}{9}\sqrt{\frac{2e}{M_i}} \cdot \frac{V_s^{3/2}}{s^2}$ |
| Plasma Frequency | $\omega_{pe} = \sqrt{\frac{n_e e^2}{\varepsilon_0 m_e}}$ |

   11.2 Etching

| Equation | Expression |
|----------|------------|
| Etch Rate | $\text{ER} = \frac{1}{\rho}\left[\Gamma_i Y + \Gamma_n \beta \theta\right]$ |
| Surface Coverage | $\theta = \frac{k_{\text{ads}} \Gamma}{k_{\text{ads}} \Gamma + k_{\text{des}} + k_{\text{react}} \Gamma_i}$ |
| Selectivity | $\mathcal{S} = \frac{\text{ER}_{\text{target}}}{\text{ER}_{\text{mask}}}$ |

   11.3 Profile Evolution

| Equation | Expression |
|----------|------------|
| Level Set | $\frac{\partial \phi}{\partial t} + V_n \|\nabla\phi\| = 0$ |
| Visibility Flux | $\Gamma(\mathbf{r}) = \int_\Omega f(\theta,\phi) \mathcal{V}(\mathbf{r},\theta,\phi) \cos\theta \, d\Omega$ |

   11.4 Transport

| Equation | Expression |
|----------|------------|
| Knudsen Flux | $\Gamma \propto \frac{1}{\text{AR}}$ (high AR limit) |
| Clausing Factor | $K = \frac{1}{1 + 3L/8r}$ |
| Ambipolar Diffusion | $D_a \nabla^2 n + S = 0$ |

   11.5 Advanced Processes

| Equation | Expression |
|----------|------------|
| ALE Coverage | $\theta(t) = \theta_{\text{sat}}(1 - e^{-k\Gamma t})$ |
| Cryogenic Passivation | $\theta_{\text{pass}} \propto \exp\left(\frac{E_{\text{des}}}{k_B T}\right)$ |