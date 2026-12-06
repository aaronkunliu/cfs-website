  Mathematical Modeling



  1. Fick's Laws

The starting point for all diffusion modeling is Fick's laws.

   1.1 Fick's First Law

Fick's First Law relates the diffusive flux to the concentration gradient:

$$
J = -D \frac{\partial C}{\partial x}
$$

 Where: 

- $J$ = diffusive flux (atoms/cm²·s)
- $D$ = diffusion coefficient (cm²/s)
- $C$ = concentration (atoms/cm³)
- $\frac{\partial C}{\partial x}$ = concentration gradient

   1.2 Fick's Second Law

Derived by combining Fick's First Law with mass conservation:

$$
\frac{\partial C}{\partial t} = -\nabla \cdot J
$$

This yields  Fick's Second Law  for constant $D$:

$$
\frac{\partial C}{\partial t} = D \frac{\partial^2 C}{\partial x^2}
$$

 For concentration-dependent or position-dependent diffusivity: 

$$
\frac{\partial C}{\partial t} = \frac{\partial}{\partial x}\left[D(C,x) \frac{\partial C}{\partial x}\right]
$$

 In three dimensions: 

$$
\frac{\partial C}{\partial t} = D \nabla^2 C = D \left( \frac{\partial^2 C}{\partial x^2} + \frac{\partial^2 C}{\partial y^2} + \frac{\partial^2 C}{\partial z^2} \right)
$$



  2. Analytical Solutions for Idealized Cases

   2.1 Case A: Constant Surface Concentration (Predeposition)

 Boundary and Initial Conditions: 

- $C(0,t) = C_s$ — surface held at solid solubility
- $C(x,0) = 0$ — wafer initially undoped
- $C(\infty,t) = 0$ — far from surface, no dopant

 Analytical Solution: 

$$
C(x,t) = C_s \cdot \text{erfc}\left(\frac{x}{2\sqrt{Dt}}\right)
$$

 Complementary Error Function Definition: 

$$
\text{erfc}(z) = \frac{2}{\sqrt{\pi}} \int_z^{\infty} e^{-u^2} \, du = 1 - \text{erf}(z)
$$

 Error Function: 

$$
\text{erf}(z) = \frac{2}{\sqrt{\pi}} \int_0^{z} e^{-u^2} \, du
$$

 Total Dose Introduced: 

$$
Q = \int_0^{\infty} C(x,t)\, dx = \frac{2C_s}{\sqrt{\pi}} \sqrt{Dt}
$$

 Key Properties: 

- Surface concentration remains constant at $C_s$
- Dose increases with $\sqrt{t}$
- Profile shape is self-similar (scales with $\sqrt{Dt}$)



   2.2 Case B: Fixed Dose / Drive-in (Gaussian)

 Conditions: 

- Total dopant $Q$ is fixed (finite source)
- $\frac{\partial C}{\partial x}\bigg|_{x=0} = 0$ — no flux through surface (reflecting boundary)
- Initial approximation: $C(x,0) = Q \cdot \delta(x)$

 Analytical Solution: 

$$
C(x,t) = \frac{Q}{\sqrt{\pi Dt}} \exp\left(-\frac{x^2}{4Dt}\right)
$$

 Profile Characteristics: 

-  Peak concentration: 
  $$
  C_p = \frac{Q}{\sqrt{\pi Dt}}
  $$

-  Characteristic diffusion length: 
  $$
  L_D = 2\sqrt{Dt}
  $$

-  Standard deviation: 
  $$
  \sigma = \sqrt{2Dt}
  $$

 Key Properties: 

- Peak decreases as $1/\sqrt{t}$
- Profile broadens as $\sqrt{t}$
- Total dose $Q$ remains constant



   2.3 Case C: Two-Step Process (Predeposition + Drive-in)

Real processes combine predeposition followed by drive-in.

 Total Diffusion Length: 

$$
(Dt)_{\text{total}} = D_1 t_1 + D_2 t_2
$$

 Where: 

- $D_1$, $t_1$ = diffusivity and time for predeposition
- $D_2$, $t_2$ = diffusivity and time for drive-in

 Profile Evolution: 

- Initially: erfc profile from predeposition
- After drive-in: approaches Gaussian as redistribution proceeds



   2.4 Useful Mathematical Approximations

 erfc approximation for large arguments ($z > 2$): 

$$
\text{erfc}(z) \approx \frac{e^{-z^2}}{z\sqrt{\pi}} \left(1 - \frac{1}{2z^2} + \frac{3}{4z^4} - \cdots \right)
$$

 erfc approximation for small arguments: 

$$
\text{erfc}(z) \approx 1 - \frac{2z}{\sqrt{\pi}} + \frac{2z^3}{3\sqrt{\pi}} - \cdots
$$



  3. Temperature Dependence: Arrhenius Behavior

The diffusion coefficient follows an Arrhenius relationship:

$$
D = D_0 \exp\left(-\frac{E_a}{kT}\right)
$$

 Where: 

- $D_0$ = pre-exponential factor (cm²/s)
- $E_a$ = activation energy (eV)
- $k$ = Boltzmann's constant ($8.617 \times 10^{-5}$ eV/K)
- $T$ = absolute temperature (K)

   3.1 Typical Diffusion Parameters in Silicon

| Dopant | $D_0$ (cm²/s) | $E_a$ (eV) | Primary Mechanism |
|--------|---------------|------------|-------------------|
| Boron (B) | ~10.5 | ~3.69 | Interstitial |
| Phosphorus (P) | ~10.5 | ~3.69 | Interstitial |
| Arsenic (As) | ~0.32 | ~3.56 | Mixed |
| Antimony (Sb) | ~5.6 | ~3.95 | Vacancy |

   3.2 Temperature Sensitivity

 Logarithmic form for analysis: 

$$
\ln(D) = \ln(D_0) - \frac{E_a}{kT}
$$

 Arrhenius plot:  $\ln(D)$ vs. $1/T$ gives:

- Slope = $-E_a/k$
- Intercept = $\ln(D_0)$

 Practical implication:  A few degrees temperature variation can significantly alter diffusion profiles due to exponential sensitivity.



  4. Concentration-Dependent Diffusion

When dopant concentration $C$ exceeds the intrinsic carrier concentration $n_i$, the diffusivity becomes concentration-dependent.

   4.1 Physical Origin

- Dopants diffuse via interaction with  charged point defects 
- At high concentrations, the  Fermi level shifts 
- This alters defect charge states and populations
- Different charge states have different diffusivities

   4.2 Intrinsic Carrier Concentration

$$
n_i = \sqrt{N_c N_v} \exp\left(-\frac{E_g}{2kT}\right)
$$

 For silicon: 

$$
n_i \approx 1.45 \times 10^{10} \text{ cm}^{-3} \quad \text{at } T = 300\text{ K}
$$

$$
n_i \approx 10^{18} - 10^{19} \text{ cm}^{-3} \quad \text{at } T = 1000°\text{C}
$$

   4.3 Generalized Diffusivity Model

The effective diffusivity considering different charge states:

$$
D_{\text{eff}} = D_i^0 + D_i^{-}\frac{n}{n_i} + D_i^{=}\left(\frac{n}{n_i}\right)^2 + D_i^{+}\frac{p}{n_i}
$$

 Where: 

- $D_i^0$ = diffusivity via neutral defects
- $D_i^{-}$ = diffusivity via singly negative defects
- $D_i^{=}$ = diffusivity via doubly negative defects
- $D_i^{+}$ = diffusivity via positive defects
- $n$, $p$ = electron and hole concentrations

   4.4 Simplified Model for n-type Dopants

For high concentration n-type dopant ($n \approx C \gg n_i$):

$$
D_{\text{eff}} \approx D_i^0 + D_i^{-}\frac{C}{n_i} + D_i^{=}\frac{C^2}{n_i^2}
$$

   4.5 Nonlinear Diffusion Equation

This transforms Fick's Second Law into a  nonlinear PDE :

$$
\frac{\partial C}{\partial t} = \frac{\partial}{\partial x}\left[D(C) \frac{\partial C}{\partial x}\right]
$$

 Expanded form: 

$$
\frac{\partial C}{\partial t} = D(C) \frac{\partial^2 C}{\partial x^2} + \frac{dD}{dC}\left(\frac{\partial C}{\partial x}\right)^2
$$

 The second term  represents  field-aided diffusion  — concentration gradients create internal electric fields that enhance diffusion.



  5. Point Defect Mediated Diffusion

   5.1 Microscopic Mechanisms

Dopant atoms diffuse by exchanging positions with point defects:

1.  Vacancy mechanism (V): 
   - Dopant hops into adjacent vacant lattice site
   - Dominant for: Sb, Ge

2.  Interstitialcy mechanism (I): 
   - Self-interstitial "kicks out" dopant
   - Dopant then kicks out another Si atom
   - Dominant for: B, P

3.  Interstitial mechanism: 
   - Dopant moves through interstitial sites
   - Less common for substitutional dopants

   5.2 Fractional Interstitial Component

The total diffusivity is partitioned:

$$
D = f_I D_I + f_V D_V = f_I D_I + (1-f_I) D_V
$$

 Where: 

- $f_I$ = fraction via interstitial mechanism
- $f_V = 1 - f_I$ = fraction via vacancy mechanism
- $D_I$, $D_V$ = diffusivities for each mechanism

   5.3 Interstitial Fraction by Dopant

| Dopant | $f_I$ | Primary Mechanism |
|--------|-------|-------------------|
| Boron (B) | ~1.0 | Fully interstitial |
| Phosphorus (P) | ~0.9–1.0 | Predominantly interstitial |
| Arsenic (As) | ~0.3–0.4 | Mixed |
| Antimony (Sb) | ~0.0 | Fully vacancy |

   5.4 Coupled Defect-Dopant Equations

A complete model requires tracking defect concentrations:

 Interstitial balance: 

$$
\frac{\partial C_I}{\partial t} = D_I \frac{\partial^2 C_I}{\partial x^2} - k_{IV} C_I C_V + G_I - \frac{C_I - C_I^*}{\tau_I}
$$

 Vacancy balance: 

$$
\frac{\partial C_V}{\partial t} = D_V \frac{\partial^2 C_V}{\partial x^2} - k_{IV} C_I C_V + G_V - \frac{C_V - C_V^*}{\tau_V}
$$

 Dopant diffusion (coupled): 

$$
\frac{\partial C_A}{\partial t} = \frac{\partial}{\partial x}\left[D_A^* \left(f_I\frac{C_I}{C_I^*} + f_V\frac{C_V}{C_V^*}\right) \frac{\partial C_A}{\partial x}\right]
$$

 Where: 

- $C_I$, $C_V$ = interstitial and vacancy concentrations
- $C_I^*$, $C_V^*$ = equilibrium concentrations
- $k_{IV}$ = I-V recombination rate constant
- $G_I$, $G_V$ = generation rates
- $\tau_I$, $\tau_V$ = relaxation time constants



  6. Transient Enhanced Diffusion (TED)

After ion implantation, lattice damage creates excess interstitials that dramatically enhance diffusion during early annealing.

   6.1 The "+1" Model

Each implanted ion, on average, creates one net interstitial:

$$
\Delta n_I = \Phi
$$

 Where: 

- $\Delta n_I$ = excess interstitials per cm²
- $\Phi$ = implant dose (ions/cm²)

 Physical basis:  The implanted atom occupies a substitutional site, displacing a Si atom into an interstitial position.

   6.2 Time Evolution of Interstitial Supersaturation

The supersaturation of interstitials decays as they recombine:

$$
\frac{dC_I}{dt} = -\frac{C_I - C_I^*}{\tau(T)}
$$

 Solution: 

$$
C_I(t) = C_I^* + (C_I^0 - C_I^*) \exp\left(-\frac{t}{\tau}\right)
$$

   6.3 Enhanced Diffusivity

During the transient period, the effective diffusivity is:

$$
D_{\text{eff}}(t) = D_i^* \cdot \frac{C_I(t)}{C_I^*}
$$

 Total diffusion: 

$$
\int_0^{t} D_{\text{eff}}(t')\, dt' = D_i^* t + \Delta(Dt)_{\text{TED}}
$$

   6.4 Practical Implications

- TED contribution can exceed equilibrium diffusion by  orders of magnitude 
- Critical for  ultra-shallow junction  formation
- Requires rapid thermal annealing (RTA) strategies
- Duration: typically milliseconds to seconds at high temperatures



  7. Oxidation-Enhanced Diffusion (OED)

Thermal oxidation of silicon injects interstitials at the SiO₂/Si interface, enhancing diffusion of interstitial-mediated dopants.

   7.1 Interstitial Injection Rate

$$
G_I = \frac{(1-\gamma) N_0}{a} \frac{dx_{ox}}{dt}
$$

 Where: 

- $\gamma$ = fraction of Si incorporated into oxide lattice
- $N_0$ = Si atomic density ($5 \times 10^{22}$ cm⁻³)
- $a$ = characteristic length
- $\frac{dx_{ox}}{dt}$ = oxidation rate

   7.2 Deal-Grove Oxidation Model

The oxide thickness follows:

$$
x_{ox}^2 + A \cdot x_{ox} = B(t + \tau)
$$

 Where: 

- $A$, $B$ = rate constants (temperature-dependent)
- $\tau$ = accounts for initial oxide

 Limiting cases: 

-  Linear regime  (thin oxide): $x_{ox} \approx \frac{B}{A}(t + \tau)$
-  Parabolic regime  (thick oxide): $x_{ox} \approx \sqrt{Bt}$

   7.3 Consequences for Dopant Diffusion

| Dopant | $f_I$ | Effect During Oxidation |
|--------|-------|------------------------|
| Boron | ~1.0 |  Enhanced  diffusion |
| Phosphorus | ~0.9 |  Enhanced  diffusion |
| Antimony | ~0.0 |  Retarded  diffusion |

 Physical explanation: 

- Oxidation injects interstitials: $C_I/C_I^* > 1$
- I-V recombination depletes vacancies: $C_V/C_V^* < 1$
- Interstitial-mediated dopants (B, P): enhanced
- Vacancy-mediated dopants (Sb): retarded



  8. Electric Field Effects

At high concentration gradients, an internal electric field develops that affects charged dopant transport.

   8.1 Built-in Electric Field

$$
E = -\frac{kT}{q} \frac{1}{n} \frac{dn}{dx}
$$

 Where: 

- $E$ = electric field (V/cm)
- $q$ = elementary charge
- $n$ = electron concentration

   8.2 Drift-Diffusion Equation

Total flux includes diffusion and drift:

$$
J = -D\frac{\partial C}{\partial x} + \mu C E
$$

 Using the Einstein relation  $D = \mu kT/q$:

$$
J = -D\frac{\partial C}{\partial x} - D\frac{C}{n}\frac{\partial n}{\partial x}
$$

   8.3 Field-Enhanced Diffusion

For a fully ionized n-type dopant ($n \approx C$):

$$
J = -D\frac{\partial C}{\partial x} - D\frac{\partial C}{\partial x} = -2D\frac{\partial C}{\partial x}
$$

 Result:  Effective diffusivity is doubled:

$$
D_{\text{eff}} = 2D
$$

 Physical interpretation:  The internal electric field pulls ionized dopants down the concentration gradient, adding to diffusive flux.

   8.4 Generalized Form

Including field effects in the diffusion equation:

$$
\frac{\partial C}{\partial t} = \frac{\partial}{\partial x}\left[D\left(1 + \frac{C}{n}\frac{\partial n}{\partial C}\right)\frac{\partial C}{\partial x}\right]
$$



  9. Numerical Solution Methods

For realistic problems with concentration-dependent diffusion, coupled defects, and complex geometries, numerical methods are essential.

   9.1 Finite Difference Discretization

 Spatial grid:  $x_i = i \cdot \Delta x$ for $i = 0, 1, 2, \ldots, N$

 Temporal grid:  $t_n = n \cdot \Delta t$ for $n = 0, 1, 2, \ldots$

 Second derivative approximation: 

$$
\frac{\partial^2 C}{\partial x^2}\bigg|_i \approx \frac{C_{i+1} - 2C_i + C_{i-1}}{(\Delta x)^2}
$$

 First derivative approximation: 

$$
\frac{\partial C}{\partial t}\bigg|^n \approx \frac{C^{n+1} - C^n}{\Delta t}
$$

   9.2 Explicit Scheme (FTCS: Forward Time, Centered Space)

$$
C_i^{n+1} = C_i^n + \frac{D \Delta t}{(\Delta x)^2}\left(C_{i+1}^n - 2C_i^n + C_{i-1}^n\right)
$$

 Define Fourier number: 

$$
F_o = \frac{D \Delta t}{(\Delta x)^2}
$$

 Compact form: 

$$
C_i^{n+1} = F_o \cdot C_{i+1}^n + (1 - 2F_o) C_i^n + F_o \cdot C_{i-1}^n
$$

 Stability criterion (von Neumann analysis): 

$$
F_o = \frac{D \Delta t}{(\Delta x)^2} \leq \frac{1}{2}
$$

   9.3 Implicit Scheme (Backward Euler)

$$
C_i^{n+1} - \frac{D \Delta t}{(\Delta x)^2}\left(C_{i+1}^{n+1} - 2C_i^{n+1} + C_{i-1}^{n+1}\right) = C_i^n
$$

 Rearranged: 

$$
-F_o \cdot C_{i-1}^{n+1} + (1 + 2F_o) C_i^{n+1} - F_o \cdot C_{i+1}^{n+1} = C_i^n
$$

 Properties: 

-  Unconditionally stable  (no restriction on $\Delta t$)
- Requires solving a  tridiagonal system  at each time step
- First-order accurate in time

   9.4 Crank-Nicolson Scheme

Average of explicit and implicit:

$$
C_i^{n+1} - \frac{F_o}{2}\left(C_{i+1}^{n+1} - 2C_i^{n+1} + C_{i-1}^{n+1}\right) = C_i^n + \frac{F_o}{2}\left(C_{i+1}^n - 2C_i^n + C_{i-1}^n\right)
$$

 Properties: 

-  Unconditionally stable 
-  Second-order accurate  in both time and space
- Requires solving tridiagonal system

   9.5 Nonlinear Problem Handling

When $D = D(C)$, iterative methods are needed:

 Picard iteration: 

1. Use $D(C^n)$ to compute $C^{n+1}$
2. Update: $D^{(k+1)} = D(C^{(k)})$
3. Iterate until convergence

 Newton-Raphson: 

Full linearization of the nonlinear system with Jacobian matrix.

   9.6 Modern TCAD Tools

Software packages solving these equations:

-  Sentaurus Process  (Synopsys)
-  ATHENA  (Silvaco)
-  FLOOPS  (University of Florida)
-  SUPREM  (Stanford)

 Features: 

- Adaptive mesh refinement near junctions/interfaces
- Coupled oxidation-diffusion-implant damage models
- Calibrated parameter databases
- 2D/3D capability for realistic device geometries



  10. Metrics

   10.1 Junction Depth

The junction depth $x_j$ is where dopant concentration equals background:

$$
C(x_j) = C_{\text{background}}
$$

 For erfc profile: 

$$
x_j = 2\sqrt{Dt} \cdot \text{erfc}^{-1}\left(\frac{C_{bg}}{C_s}\right)
$$

 For Gaussian profile: 

$$
x_j = 2\sqrt{Dt \cdot \ln\left(\frac{Q}{C_{bg}\sqrt{\pi Dt}}\right)}
$$

 Simplified (when $C_p \gg C_{bg}$): 

$$
x_j \approx 2\sqrt{Dt \cdot \ln\left(\frac{C_p}{C_{bg}}\right)}
$$

   10.2 Sheet Resistance

$$
R_s = \frac{1}{q \int_0^{x_j} \mu(C) \cdot C \, dx}
$$

 For uniform mobility approximation: 

$$
R_s \approx \frac{1}{q \cdot \mu_{\text{avg}} \cdot Q}
$$

 Where: 

- $R_s$ = sheet resistance (Ω/□)
- $q$ = elementary charge ($1.6 \times 10^{-19}$ C)
- $\mu$ = carrier mobility (cm²/V·s)
- $Q$ = dose (atoms/cm²)

   10.3 Characteristic Diffusion Length

$$
L_D = 2\sqrt{Dt}
$$

 This parameter: 

- Characterizes profile spread
- Used to estimate junction depth
- Scales as $\sqrt{t}$



  11. Mathematical

| Model Level | Equation Type | Complexity | When to Use |
|-------------|---------------|------------|-------------|
|  Constant D  | Linear PDE | Low | Quick estimates, low concentration |
|  D(C)  | Nonlinear PDE | Medium | High concentration, short channels |
|  Coupled defect  | System of nonlinear PDEs | High | TED, OED, advanced nodes |
|  Atomistic (KMC)  | Stochastic | Very High | Ultra-shallow junctions, statistical effects |

   Equations

| Process | Key Equation |
|---------|--------------|
| Basic diffusion | $\frac{\partial C}{\partial t} = D \frac{\partial^2 C}{\partial x^2}$ |
| Temperature dependence | $D = D_0 \exp(-E_a/kT)$ |
| Concentration dependence | $D_{\text{eff}} = D_i^0 + D_i^{-}(n/n_i) + D_i^{=}(n/n_i)^2$ |
| Field enhancement | $J = -2D \frac{\partial C}{\partial x}$ (for $n \approx C$) |
| TED enhancement | $D_{\text{eff}} = D_i^* \cdot (C_I/C_I^*)$ |