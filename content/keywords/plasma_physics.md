Semiconductor Manufacturing Plasma Physics


Plasma physics is fundamental to modern semiconductor manufacturing. Plasmas—ionized gases containing free electrons, ions, and neutral species—enable the nanoscale precision required for fabricating integrated circuits.

Why Plasmas Are Essential

The semiconductor industry adopted plasma-based processes because thermal chemistry alone cannot provide:

- Anisotropic (directional) etching — Critical for defining vertical sidewalls at nanometer scales
- Low-temperature processing — Avoids damaging previous layers or causing dopant diffusion
- Access to reactive species — Species that wouldn't exist in thermal equilibrium
- Independent parameter control — Separate tuning of ion energy and ion flux



Fundamental Plasma Parameters

Debye Length

The Debye length characterizes the distance over which charge screening occurs:

$$
\lambda_D = \sqrt{\frac{\varepsilon_0 k_B T_e}{n_e e^2}}
$$

Where:

- $\varepsilon_0$ — Permittivity of free space ($8.854 \times 10^{-12}$ F/m)
- $k_B$ — Boltzmann constant ($1.381 \times 10^{-23}$ J/K)
- $T_e$ — Electron temperature (K or eV)
- $n_e$ — Electron density (m⁻³)
- $e$ — Elementary charge ($1.602 \times 10^{-19}$ C)

Typical values in processing plasmas: $\lambda_D \approx 10 - 100 \, \mu\text{m}$

Plasma Frequency

The electron plasma frequency determines the timescale of collective electron oscillations:

$$
\omega_{pe} = \sqrt{\frac{n_e e^2}{\varepsilon_0 m_e}}
$$

Or in practical units:

$$
f_{pe} \approx 9 \sqrt{n_e} \quad \text{(Hz, with } n_e \text{ in m}^{-3}\text{)}
$$

Plasma Parameter (Coupling Parameter)

$$
\Lambda = n_e \lambda_D^3
$$

For weakly coupled plasmas (typical in processing): $\Lambda \gg 1$

Mean Free Path

The mean free path for collisions is:

$$
\lambda_{mfp} = \frac{1}{n_g \sigma}
$$

Where:

- $n_g$ — Neutral gas density (m⁻³)
- $\sigma$ — Collision cross-section (m²)

At pressure $p$ and temperature $T$:

$$
n_g = \frac{p}{k_B T}
$$



Plasma Generation Methods

Capacitively Coupled Plasma (CCP)

Configuration: RF power applied across parallel plate electrodes

Key characteristics:

- Typical frequency: $f = 13.56$ MHz (ISM band)
- Plasma density: $n_e \approx 10^9 - 10^{10}$ cm⁻³
- Electrons oscillate in the RF field, ionizing gas through collisions

Dual-frequency CCP:

- High frequency (40–100 MHz): Controls plasma density
- Low frequency (2–13 MHz): Controls ion bombardment energy

Power balance:

$$
P_{RF} = P_{ion} + P_{electron} + P_{wall} + P_{radiation}
$$

Inductively Coupled Plasma (ICP)

Configuration: RF current in a coil induces electric field in the plasma

Key characteristics:

- Higher plasma density: $n_e \approx 10^{11} - 10^{12}$ cm⁻³
- Better decoupling of ion flux and energy
- Power deposition via induced electric field

Induced electric field:

$$
\nabla \times \vec{E} = -\frac{\partial \vec{B}}{\partial t}
$$

Skin depth (power penetration):

$$
\delta = \sqrt{\frac{2}{\omega \mu_0 \sigma_p}}
$$

Where $\sigma_p$ is plasma conductivity.

Electron Cyclotron Resonance (ECR)

Resonance condition:

$$
\omega_{RF} = \omega_{ce} = \frac{eB}{m_e}
$$

At $f = 2.45$ GHz (microwave):

$$
B_{res} = \frac{2\pi f m_e}{e} \approx 875 \, \text{Gauss}
$$



Sheath Physics

Sheath Formation

At plasma-surface boundaries, electrons escape faster than ions, creating a region of net positive charge (the sheath).

Plasma potential vs. floating potential:

$$
V_p - V_f = \frac{k_B T_e}{2e} \ln\left(\frac{m_i}{2\pi m_e}\right)
$$

For argon ($m_i = 40$ amu):

$$
V_p - V_f \approx 4.7 \, \frac{k_B T_e}{e}
$$

Child-Langmuir Law

Ion current density through a collisionless sheath:

$$
J_i = \frac{4\varepsilon_0}{9} \sqrt{\frac{2e}{m_i}} \frac{V_s^{3/2}}{d^2}
$$

Where:

- $V_s$ — Sheath voltage (V)
- $d$ — Sheath thickness (m)
- $m_i$ — Ion mass (kg)

Bohm Criterion

Ions entering the sheath must have velocity at least:

$$
v_B = \sqrt{\frac{k_B T_e}{m_i}}
$$

This is the Bohm velocity—ions are pre-accelerated in the presheath region.

Sheath Thickness

Matrix sheath approximation:

$$
s \approx \lambda_D \left(\frac{2V_s}{T_e}\right)^{1/2}
$$

Child-Langmuir sheath:

$$
s \approx \frac{2}{3}\lambda_D \left(\frac{2V_s}{T_e}\right)^{3/4}
$$



Ion Energy Distribution Function (IEDF)

DC Sheath

For a DC or low-frequency sheath, ions gain energy:

$$
E_i = eV_s
$$

Monoenergetic distribution (idealized).

RF Sheath (Single Frequency)

The IEDF is bimodal with peaks at:

$$
E_{max} = e(V_{dc} + V_{rf})
$$

$$
E_{min} = e(V_{dc} - V_{rf})
$$

Peak separation:

$$
\Delta E = 2eV_{rf}
$$

Ion Transit Time

$$
\tau_i = \frac{3s}{v_B}
$$

When $\omega \tau_i \gg 1$: Ions respond to time-averaged sheath voltage

When $\omega \tau_i \ll 1$: Ions respond to instantaneous voltage



Plasma Chemistry

Electron Impact Reactions

Ionization:

$$
e^- + A \rightarrow A^+ + 2e^-
$$

Rate coefficient (Arrhenius form):

$$
k_{iz} = k_0 \exp\left(-\frac{E_{iz}}{k_B T_e}\right)
$$

Dissociation:

$$
e^- + AB \rightarrow A + B + e^-
$$

Dissociative attachment:

$$
e^- + AB \rightarrow A + B^-
$$

Reaction Rate Coefficients

General form integrating over EEDF $f(\varepsilon)$:

$$
k = \int_0^\infty \sigma(\varepsilon) v(\varepsilon) f(\varepsilon) \, d\varepsilon
$$

Where:

- $\sigma(\varepsilon)$ — Energy-dependent cross-section
- $v(\varepsilon) = \sqrt{2\varepsilon/m_e}$ — Electron velocity
- $f(\varepsilon)$ — Electron energy distribution function (EEDF)

Maxwellian EEDF

$$
f(\varepsilon) = \frac{2\sqrt{\varepsilon}}{\sqrt{\pi}(k_B T_e)^{3/2}} \exp\left(-\frac{\varepsilon}{k_B T_e}\right)
$$

Processing plasmas often have non-Maxwellian EEDFs (Druyvesteyn, bi-Maxwellian).



Etch Mechanisms

Ion-Enhanced Etching

Etch yield as function of ion energy:

$$
Y(E) = A\left(\sqrt{E} - \sqrt{E_{th}}\right)
$$

Where:

- $Y$ — Atoms removed per incident ion
- $E$ — Ion energy
- $E_{th}$ — Threshold energy
- $A$ — Material-dependent constant

Etch Rate

$$
\text{ER} = \frac{\Gamma_i \cdot Y(E) \cdot M}{\rho \cdot N_A}
$$

Where:

- $\Gamma_i$ — Ion flux (ions/cm²·s)
- $Y(E)$ — Etch yield (atoms/ion)
- $M$ — Molar mass (g/mol)
- $\rho$ — Material density (g/cm³)
- $N_A$ — Avogadro's number

Selectivity

$$
S = \frac{\text{ER}_{\text{target}}}{\text{ER}_{\text{mask}}}
$$

High selectivity requires:

- Different threshold energies for target vs. mask
- Chemical selectivity of reactive species

Anisotropy

$$
A = 1 - \frac{\text{ER}_{\text{lateral}}}{\text{ER}_{\text{vertical}}}
$$

- $A = 1$: Perfectly anisotropic (vertical sidewalls)
- $A = 0$: Isotropic etching



Aspect Ratio Dependent Etching (ARDE)

Knudsen Transport

In high aspect ratio features, neutral transport is limited:

$$
\Gamma_n(z) = \Gamma_n(0) \cdot K\left(\frac{z}{w}\right)
$$

Where $K$ is the Clausing factor depending on aspect ratio $z/w$.

Ion Angular Distribution

Due to sheath collisions and thermal spread:

$$
f(\theta) \propto \exp\left(-\frac{\theta^2}{2\theta_0^2}\right)
$$

Where $\theta_0 \approx \sqrt{T_i/eV_s}$ is the characteristic angular spread.

Charging Effects

In insulating features, differential charging creates:

$$
\vec{E}_{local} = -\nabla V_{charge}
$$

This deflects ions, causing profile distortions.



Atomic Layer Etching (ALE)

Self-Limiting Reactions

Modification step (e.g., chlorination):

$$
\text{Si}_{(s)} + \text{Cl}_{(g)} \rightarrow \text{Si-Cl}_{(surface)}
$$

Coverage follows Langmuir kinetics:

$$
\theta = \frac{K \cdot p_{Cl}}{1 + K \cdot p_{Cl}}
$$

Removal step:

$$
\text{Si-Cl}_{(surface)} + \text{Ar}^+ \rightarrow \text{SiCl}_x \uparrow
$$

Etch Per Cycle (EPC)

$$
\text{EPC} \approx \frac{a_0}{2} \approx 0.1 - 0.3 \, \text{nm/cycle}
$$

Where $a_0$ is the lattice constant.



Plasma-Enhanced CVD (PECVD)

Deposition Rate

$$
R_{dep} = \frac{S \cdot \Gamma_{precursor}}{n_{film}}
$$

Where:

- $S$ — Sticking coefficient
- $\Gamma_{precursor}$ — Precursor flux
- $n_{film}$ — Atomic density of deposited film

Arrhenius Temperature Dependence

$$
R = R_0 \exp\left(-\frac{E_a}{k_B T}\right)
$$

Plasma reduces effective activation energy $E_a$ by providing reactive species.



Critical Process Parameters

Summary Table

| Parameter | Symbol | Controlled By | Affects |
|-----------|--------|---------------|---------|
| Ion energy | $E_i$ | Bias power | Etch rate, damage, anisotropy |
| Ion flux | $\Gamma_i$ | Source power | Etch rate, throughput |
| Neutral flux | $\Gamma_n$ | Gas flow, pressure | Chemistry, selectivity |
| Electron temperature | $T_e$ | Power, pressure | Dissociation rates |
| Gas pressure | $p$ | Throttle valve | Mean free path, density |

Scaling Relations

Ion flux vs. source power:

$$
\Gamma_i \propto P_{source}^{0.5-1.0}
$$

Ion energy vs. bias power:

$$
E_i \propto \frac{P_{bias}}{\Gamma_i}
$$

Plasma density vs. pressure (low pressure):

$$
n_e \propto p \cdot P_{source}
$$



Pulsed Plasmas

Time-Averaged Properties

Duty cycle:

$$
D = \frac{t_{on}}{t_{on} + t_{off}}
$$

Effective power:

$$
P_{eff} = D \cdot P_{peak}
$$

Electron Temperature Decay

During power-off phase:

$$
T_e(t) = T_e(0) \exp\left(-\frac{t}{\tau_e}\right)
$$

Where $\tau_e \sim 10-100 \, \mu\text{s}$ is the electron energy relaxation time.

Benefits

- Modified IEDF (narrower distribution)
- Reduced plasma-induced damage
- Enhanced negative ion formation
- Improved selectivity



Plasma Diagnostics

Langmuir Probe

Electron density from saturation current:

$$
n_e = \frac{I_{e,sat}}{0.61 \cdot e \cdot A_p \cdot v_B}
$$

Electron temperature from I-V curve:

$$
T_e = \frac{e}{k_B} \left(\frac{d \ln I_e}{dV}\right)^{-1}
$$

Optical Emission Spectroscopy (OES)

Actinometry for radical density:

$$
\frac{n_X}{n_{Ar}} = C \cdot \frac{I_X}{I_{Ar}}
$$

Where $C$ is a calibration constant.



Damage Mechanisms

Displacement Damage

Threshold energy for displacement:

$$
E_{th} = \frac{E_d (M_i + M_t)^2}{4 M_i M_t}
$$

Where:

- $E_d$ — Displacement energy (~15 eV for Si)
- $M_i$, $M_t$ — Ion and target masses

Charging Damage

Gate oxide voltage stress:

$$
V_{ox} = \frac{Q_{accumulated}}{C_{ox}}
$$

Critical for thin gate dielectrics (breakdown ~10 MV/cm).



EUV Source Plasma

Tin Plasma Emission

Wien displacement for 13.5 nm:

$$
T = \frac{b}{\lambda} = \frac{2.898 \times 10^{-3}}{13.5 \times 10^{-9}} \approx 2 \times 10^5 \, \text{K}
$$

Conversion Efficiency

$$
\text{CE} = \frac{P_{EUV}}{P_{laser}} \approx 5-6\%
$$



Modeling Approaches

Global (0D) Model

Rate equations for species densities:

$$
\frac{dn_i}{dt} = \sum_j k_j \prod_l n_l - \frac{n_i}{\tau_{loss}}
$$

Fluid Model

Continuity:

$$
\frac{\partial n}{\partial t} + \nabla \cdot (n\vec{v}) = S - L
$$

Momentum:

$$
mn\frac{\partial \vec{v}}{\partial t} = qn\vec{E} - \nabla p - mn\nu_m\vec{v}
$$

Energy:

$$
\frac{\partial}{\partial t}\left(\frac{3}{2}nk_B T\right) + \nabla \cdot \vec{q} = P_{heating} - P_{loss}
$$

Particle-in-Cell (PIC)

Newton's equations for individual particles:

$$
m\frac{d\vec{v}}{dt} = q(\vec{E} + \vec{v} \times \vec{B})
$$

$$
\frac{d\vec{x}}{dt} = \vec{v}
$$

Poisson's equation for self-consistent fields:

$$
\nabla^2 \phi = -\frac{\rho}{\varepsilon_0}
$$



Key Equations

| Quantity | Equation |
|----------|----------|
| Debye length | $\lambda_D = \sqrt{\varepsilon_0 k_B T_e / n_e e^2}$ |
| Plasma frequency | $\omega_{pe} = \sqrt{n_e e^2 / \varepsilon_0 m_e}$ |
| Bohm velocity | $v_B = \sqrt{k_B T_e / m_i}$ |
| Child-Langmuir current | $J_i = (4\varepsilon_0/9)\sqrt{2e/m_i} \cdot V_s^{3/2}/d^2$ |
| Etch yield | $Y(E) = A(\sqrt{E} - \sqrt{E_{th}})$ |
| Selectivity | $S = \text{ER}_{target} / \text{ER}_{mask}$ |
| Anisotropy | $A = 1 - \text{ER}_{lateral} / \text{ER}_{vertical}$ |