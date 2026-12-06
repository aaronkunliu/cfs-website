Monte Carlo Simulation:



 

  1. Introduction

   1.1 Why Monte Carlo for Semiconductors?

Semiconductor manufacturing involves:

-  Nanometer-scale features  (3nm, 5nm nodes) where atomic-scale randomness matters
-  Hundreds of process steps , each with inherent variability
-  High-dimensional parameter spaces  (100s–1000s of variables)
-  Rare event statistics  (yield prediction for 99%+ target yields)

Classical numerical methods fail due to the  curse of dimensionality . Monte Carlo's key advantage:

$$
\text{Error} = O\left(\frac{1}{\sqrt{N}}\right) \quad \text{independent of dimensionality}
$$

   1.2 Key Applications

-  Process variability modeling : Understanding how variations in lithography, etching, doping affect device parameters
-  Yield prediction : Estimating what percentage of chips will work
-  Circuit performance analysis : Predicting speed, power consumption distributions
-  Design for manufacturability (DFM) : Ensuring designs are robust to process variations
-  Statistical timing analysis : Understanding timing margins
-  Device physics simulation : Modeling carrier transport, quantum effects

 

  2. Fundamental Monte Carlo Mathematics

   2.1 Basic Monte Carlo Integration

To estimate an integral:

$$
I = \int_D f(x) \, p(x) \, dx
$$

The  Monte Carlo estimator :

$$
\hat{I} = \frac{1}{N} \sum_{i=1}^{N} f(x_i), \quad x_i \sim p(x)
$$

 Error bound  (Central Limit Theorem):

$$
\text{Standard Error} = \frac{\sigma}{\sqrt{N}}
$$

where $\sigma$ is the standard deviation of $f(x)$.

   2.2 Random Number Generation

   2.2.1 Linear Congruential Generator

$$
X_{n+1} = (aX_n + c) \mod m
$$

-  Parameters : multiplier $a$, increment $c$, modulus $m$
-  Period : at most $m$

   2.2.2 Box-Muller Transform (Uniform → Gaussian)

$$
Z_0 = \sqrt{-2 \ln U_1} \cos(2\pi U_2)
$$

$$
Z_1 = \sqrt{-2 \ln U_1} \sin(2\pi U_2)
$$

where:

- $U_1, U_2 \sim \text{Uniform}(0,1)$
- $Z_0, Z_1 \sim \mathcal{N}(0,1)$

   2.2.3 Inverse Transform Method

$$
X = F^{-1}(U)
$$

where $F$ is the CDF of the desired distribution and $U \sim \text{Uniform}(0,1)$.

   2.3 Modern PRNGs for Parallel Computing

-  Mersenne Twister (MT19937) : Period $2^{19937} - 1$
-  Xorshift : Fast, good statistical properties
-  PCG (Permuted Congruential Generator) : Statistically excellent
-  Counter-based (Philox, Threefry) : Ideal for GPU parallelization

 

  3. Process Variation Modeling

   3.1 Parameter Decomposition

A device parameter $P$ is modeled as:

$$
P = P_{\text{nom}} + \Delta P_{\text{sys}}(x,y) + \Delta P_{\text{global}} + \Delta P_{\text{local}}
$$

where:

-  Systematic variation :
  $$
  \Delta P_{\text{sys}}(x,y) = \sum_{i,j} a_{ij} x^i y^j
  $$
  (spatial polynomial)

-  Global variation  (wafer-to-wafer, lot-to-lot):
  $$
  \Delta P_{\text{global}} \sim \mathcal{N}(0, \sigma_g^2)
  $$

-  Local variation  (device-to-device):
  $$
  \Delta P_{\text{local}} \sim \mathcal{N}(0, \sigma_l^2)
  $$

   3.2 Spatial Correlation Structure

Local variations often exhibit spatial correlation:

$$
\text{Cov}(\Delta P(\mathbf{r}_1), \Delta P(\mathbf{r}_2)) = \sigma^2 \cdot \rho(|\mathbf{r}_1 - \mathbf{r}_2|)
$$

   Common Correlation Functions

| Model | Formula | Characteristics |
|  -|   |     --|
| Exponential | $\rho(d) = e^{-d/\lambda}$ | Sharp near-field correlation |
| Gaussian | $\rho(d) = e^{-(d/\lambda)^2}$ | Smoother correlation decay |
| Matérn | $\rho(d) = \frac{2^{1-\nu}}{\Gamma(\nu)} \left(\frac{d}{\lambda}\right)^\nu K_\nu\left(\frac{d}{\lambda}\right)$ | Flexible smoothness parameter $\nu$ |

   3.3 Generating Correlated Samples

Given covariance matrix $\mathbf{\Sigma}$, use  Cholesky decomposition :

$$
\mathbf{\Sigma} = \mathbf{L}\mathbf{L}^T
$$

Generate correlated samples:

$$
\mathbf{X} = \boldsymbol{\mu} + \mathbf{L}\mathbf{Z}
$$

where $\mathbf{Z}$ is a vector of independent standard normals.

   3.4 Pelgrom's Mismatch Law

For transistor mismatch (critical for analog/SRAM):

$$
\sigma(\Delta V_{th}) = \frac{A_{VT}}{\sqrt{WL}}
$$

$$
\sigma\left(\frac{\Delta \beta}{\beta}\right) = \frac{A_\beta}{\sqrt{WL}}
$$

where:

- $A_{VT}$: Threshold voltage mismatch coefficient (typical: 1-5 mV·μm)
- $A_\beta$: Current factor mismatch coefficient (typical: 1-2 %·μm)
- $W$: Gate width
- $L$: Gate length

 

  4. Statistical Static Timing Analysis (SSTA)

   4.1 Gate Delay Model

$$
d = d_0 + \sum_i a_i \Delta P_i + \sum_i \beta_{ii} (\Delta P_i)^2 + \sum_{i<j} \beta_{ij} \Delta P_i \Delta P_j + \epsilon
$$

where:

- $d_0$: Nominal delay
- $\Delta P_i$: Random process parameter variations
- $a_i$: First-order sensitivity coefficients
- $\beta_{ij}$: Second-order sensitivity coefficients
- $\epsilon$: Random error term

   4.2 Path Delay Statistics

For a path with gates in series:

$$
D_{\text{path}} = \sum_{k=1}^{n} d_k
$$

If delays are jointly Gaussian:

-  Mean :
  $$
  \mu_{\text{path}} = \sum_{k=1}^{n} \mu_k
  $$

-  Variance :
  $$
  \sigma^2_{\text{path}} = \sum_{i=1}^{n} \sum_{j=1}^{n} \text{Cov}(d_i, d_j)
  $$

   4.3 The MAX Problem

For parallel paths, circuit delay is:

$$
D = \max(D_1, D_2, \ldots, D_n)
$$

For Gaussian random variables, MAX has  no closed-form solution —this is why Monte Carlo is essential.

   Clark's Approximation (Two Gaussians)

For $X \sim \mathcal{N}(\mu_X, \sigma_X^2)$ and $Y \sim \mathcal{N}(\mu_Y, \sigma_Y^2)$ with correlation $\rho$:

$$
\mathbb{E}[\max(X,Y)] = \mu_X \Phi(\alpha) + \mu_Y \Phi(-\alpha) + \theta \cdot \phi(\alpha)
$$

where:

- $\theta = \sqrt{\sigma_X^2 + \sigma_Y^2 - 2\rho\sigma_X\sigma_Y}$
- $\alpha = \frac{\mu_X - \mu_Y}{\theta}$
- $\Phi(\cdot)$: Standard normal CDF
- $\phi(\cdot)$: Standard normal PDF

 

  5. Device Physics Monte Carlo

   5.1 Boltzmann Transport Equation

$$
\frac{\partial f}{\partial t} + \mathbf{v} \cdot \nabla_{\mathbf{r}} f + \frac{\mathbf{F}}{\hbar} \cdot \nabla_{\mathbf{k}} f = \left(\frac{\partial f}{\partial t}\right)_{\text{coll}}
$$

where:

- $f(\mathbf{r}, \mathbf{k}, t)$: Carrier distribution function
- $\mathbf{v}$: Carrier velocity
- $\mathbf{F}$: External force (electric field)
- $\hbar$: Reduced Planck constant
- Right-hand side: Collision integral

   5.2 Monte Carlo Solution (Ensemble Method)

   Algorithm Steps

1.  Initialize  carriers with thermal distribution:
   $$
   f_0(\mathbf{k}) \propto \exp\left(-\frac{E(\mathbf{k})}{k_B T}\right)
   $$

2.  Free flight  between scattering events:
   $$
   \mathbf{r}(t + \Delta t) = \mathbf{r}(t) + \mathbf{v} \Delta t
   $$
   $$
   \mathbf{k}(t + \Delta t) = \mathbf{k}(t) + \frac{\mathbf{F} \Delta t}{\hbar}
   $$

3.  Scattering event : Determine new state $\mathbf{k}'$

4.  Repeat  and collect statistics

   5.3 Self-Scattering Method

Time to next scattering event:

$$
\Delta t = -\frac{\ln(r)}{\Gamma_{\max}}
$$

where:

- $r \sim \text{Uniform}(0,1)$
- $\Gamma_{\max}$: Maximum total scattering rate

Probability of real (vs. self) scattering:

$$
P_{\text{real}} = \frac{\Gamma_{\text{total}}(\mathbf{k})}{\Gamma_{\max}}
$$

   5.4 Scattering Mechanisms

 Fermi's Golden Rule :

$$
\Gamma(\mathbf{k} \to \mathbf{k}') = \frac{2\pi}{\hbar} |M_{\mathbf{k},\mathbf{k}'}|^2 \delta(E_{\mathbf{k}'} - E_{\mathbf{k}} \pm \hbar\omega)
$$

| Mechanism | Energy Dependence | Notes |
|   --|      -|  -|
| Acoustic phonon | $\propto E^{1/2}$ | Elastic, isotropic |
| Optical phonon | $\propto (N_q + 1/2 \pm 1/2)$ | Inelastic, $\hbar\omega \sim 60$ meV |
| Ionized impurity | $\propto E^{-3/2}$ | Brooks-Herring, Conwell-Weisskopf |
| Surface roughness | $\propto E_\perp$ | Critical in thin-body devices |

 

  6. Yield Modeling

   6.1 Defect-Limited Yield

   Poisson Model

$$
Y = e^{-AD}
$$

where:

- $A$: Chip area
- $D$: Defect density (defects/cm²)

   Murphy's Model (Clustered Defects)

$$
Y = \left(\frac{1 - e^{-AD}}{AD}\right)^2
$$

   Negative Binomial Model

$$
Y = \left(1 + \frac{AD}{\alpha}\right)^{-\alpha}
$$

where $\alpha$ is the clustering parameter.

   6.2 Parametric Yield (Monte Carlo)

$$
Y = P(\text{all specs met}) = \mathbb{E}[\mathbf{1}_{\text{pass}}]
$$

Monte Carlo estimate:

$$
\hat{Y} = \frac{1}{N} \sum_{i=1}^{N} \mathbf{1}_{\text{pass}}(\mathbf{X}_i)
$$

   Confidence Interval

For binomial proportion with $k$ passes out of $N$ trials:

$$
\hat{Y} \pm z_{\alpha/2} \sqrt{\frac{\hat{Y}(1-\hat{Y})}{N}}
$$

   Sample Size Requirements

For yield $Y$ with relative error $\epsilon$:

$$
N \approx \frac{z^2 (1-Y)}{\epsilon^2 Y}
$$

 Example : For $Y = 99.9\%$, $\epsilon = 1\%$, $z = 1.96$:

$$
N \approx \frac{(1.96)^2 \times 0.001}{(0.01)^2 \times 0.999} \approx 38,000
$$

 

  7. Variance Reduction Techniques

   7.1 Importance Sampling

Change measure to focus on rare events:

$$
I = \int f(x) p(x) \, dx = \int \frac{f(x) p(x)}{q(x)} q(x) \, dx
$$

Estimator:

$$
\hat{I}_{IS} = \frac{1}{N} \sum_{i=1}^{N} \frac{f(x_i) p(x_i)}{q(x_i)}, \quad x_i \sim q(x)
$$

 Optimal importance distribution :

$$
q^*(x) \propto |f(x)| p(x)
$$

 Variance reduction factor  can be orders of magnitude for rare events.

   7.2 Latin Hypercube Sampling (LHS)

   Algorithm

1. Divide each of $d$ dimensions into $N$ equal strata
2. Sample once from each stratum per dimension
3. Randomly pair samples across dimensions

   Properties

- Ensures marginal coverage of each dimension
- Variance reduction over simple random sampling:
  $$
  \text{Var}_{LHS} \leq \text{Var}_{SRS}
  $$
- Especially effective for additive functions

   7.3 Quasi-Monte Carlo (QMC)

Replace random sequences with  low-discrepancy sequences :

   Halton Sequence

For dimension $j$ with prime base $b_j$:

$$
x_n^{(j)} = \sum_{k=0}^{\infty} a_k(n) b_j^{-(k+1)}
$$

where $n = \sum_k a_k(n) b_j^k$ (base-$b_j$ representation).

   Error Bounds

| Method | Error |
|  --|  -|
| Monte Carlo | $O(N^{-1/2})$ |
| Quasi-Monte Carlo | $O(N^{-1} (\log N)^d)$ |
| Randomized QMC | $O(N^{-3/2+\epsilon})$ for smooth $f$ |

   7.4 Control Variates

If $g(x)$ has known expectation and correlates with $f(x)$:

$$
\hat{I}_{CV} = \frac{1}{N}\sum_{i=1}^{N} \left[f(x_i) - c\left(g(x_i) - \mathbb{E}[g]\right)\right]
$$

 Optimal coefficient :

$$
c^* = \frac{\text{Cov}(f, g)}{\text{Var}(g)}
$$

 Variance reduction :

$$
\text{Var}(\hat{I}_{CV}) = \text{Var}(\hat{I})(1 - \rho_{fg}^2)
$$

   7.5 Antithetic Variates

Use negatively correlated samples:

$$
\hat{I} = \frac{1}{2N}\sum_{i=1}^{N} \left[f(x_i) + f(\tilde{x}_i)\right]
$$

For uniform $U$, use $\tilde{U} = 1 - U$.

 

  8. Response Surface Methodology

   8.1 Polynomial Surrogate

   Second-Order Model

$$
y = \beta_0 + \sum_{i=1}^{d} \beta_i x_i + \sum_{i=1}^{d} \beta_{ii} x_i^2 + \sum_{i<j} \beta_{ij} x_i x_j + \epsilon
$$

   Design of Experiments (DoE)

| Design | Points | Features |
|  --|  --|   -|
| Full Factorial | $2^d$ | All combinations |
| Fractional Factorial | $2^{d-p}$ | Resolution III-V |
| Central Composite | $2^d + 2d + 1$ | Quadratic estimation |
| Box-Behnken | $2d(d-1) + 1$ | No corner points |

   8.2 Gaussian Process (Kriging)

$$
y(x) \sim \mathcal{GP}(m(x), k(x, x'))
$$

   Squared Exponential Kernel

$$
k(x, x') = \sigma^2 \exp\left(-\frac{\|x - x'\|^2}{2\ell^2}\right)
$$

   Predictive Distribution

$$
y^* | \mathbf{y} \sim \mathcal{N}(\mu^*, \sigma^{*2})
$$

where:

$$
\mu^* = \mathbf{k}_*^T (\mathbf{K} + \sigma_n^2 \mathbf{I})^{-1} \mathbf{y}
$$

$$
\sigma^{*2} = k(x^*, x^*) - \mathbf{k}_*^T (\mathbf{K} + \sigma_n^2 \mathbf{I})^{-1} \mathbf{k}_*
$$

 

  9. Lithography Stochastics

   9.1 Photon Shot Noise (EUV)

Number of photons absorbed:

$$
N \sim \text{Poisson}\left(\frac{I \cdot A \cdot t}{E_{\text{photon}}}\right)
$$

For EUV ($\lambda = 13.5$ nm):

$$
E_{\text{photon}} = \frac{hc}{\lambda} = \frac{1240 \text{ eV·nm}}{13.5 \text{ nm}} \approx 92 \text{ eV}
$$

 Signal-to-noise ratio :

$$
\text{SNR} = \sqrt{N}
$$

   9.2 Line Edge Roughness (LER)

   Power Spectral Density Model

$$
\text{PSD}(f) = \frac{A}{1 + (2\pi f \cdot \xi)^\alpha}
$$

where:

- $A$: Amplitude parameter
- $\xi$: Correlation length (20-50 nm typical)
- $\alpha$: Roughness exponent (typically 2-4)

   Key Metrics

-  $\sigma_{LER}$ : RMS roughness (2-4 nm typical)
  $$
  \sigma_{LER}^2 = \int_0^\infty \text{PSD}(f) \, df
  $$

-  Correlation length $\xi$ : Distance for correlation to decay to $1/e$

   Generation via Spectral Synthesis

1. Generate white noise in frequency domain: $\tilde{W}(f)$
2. Filter:
   $$
   \tilde{X}(f) = \sqrt{\text{PSD}(f)} \cdot \tilde{W}(f)
   $$
3. Inverse FFT to spatial domain

   9.3 Stochastic Resist Model

Chemical amplification resist simulation:

-  Photo-acid generator (PAG) : Random positions, Poisson distributed
-  Acid generation : $P_{\text{gen}} = 1 - e^{-\sigma I}$
-  Diffusion : Random walk with $D = D_0 e^{-E_a/k_B T}$
-  Deprotection : First-order kinetics

 

  10. Reliability Monte Carlo

   10.1 Time-Dependent Dielectric Breakdown (TDDB)

   Percolation Model

- Defects generated randomly in oxide
- Rate: $\lambda(E, T) = \lambda_0 \exp\left(\frac{\gamma E}{k_B T}\right)$
- Breakdown when defect path percolates

   Weibull Statistics

$$
F(t) = 1 - \exp\left[-\left(\frac{t}{\eta}\right)^\beta\right]
$$

where:

- $\eta$: Scale parameter (characteristic lifetime)
- $\beta$: Shape parameter (Weibull slope)

 Mean Time to Failure :

$$
\text{MTTF} = \eta \cdot \Gamma\left(1 + \frac{1}{\beta}\right)
$$

   10.2 Electromigration

   Atomic Flux Equation

$$
J = \frac{D_a C}{k_B T}\left(Z^* e \rho j - \Omega \frac{\partial \sigma}{\partial x}\right)
$$

where:

- $D_a$: Atomic diffusivity
- $Z^*$: Effective charge number
- $\rho$: Resistivity
- $j$: Current density
- $\Omega$: Atomic volume
- $\sigma$: Mechanical stress

   Black's Equation

$$
\text{MTTF} = A \cdot j^{-n} \cdot \exp\left(\frac{E_a}{k_B T}\right)
$$

Typical values: $n \approx 2$, $E_a \approx 0.7-0.9$ eV

   10.3 Hot Carrier Injection (HCI)

Monte Carlo tracks energetic carriers:

1. Solve BTE for carrier energy distribution
2. Calculate injection probability:
   $$
   P_{\text{inj}} = \int_{E_b}^\infty f(E) \, dE
   $$
   where $E_b$ is the barrier height

3. Track interface trap generation

 

  11. Dimension Reduction

   11.1 Principal Component Analysis (PCA)

For correlated process variations $\mathbf{X}$ with covariance $\mathbf{\Sigma}$:

   Eigendecomposition

$$
\mathbf{\Sigma} = \mathbf{V} \mathbf{\Lambda} \mathbf{V}^T
$$

where $\mathbf{\Lambda} = \text{diag}(\lambda_1, \lambda_2, \ldots, \lambda_d)$ with $\lambda_1 \geq \lambda_2 \geq \cdots \geq \lambda_d$.

   Reduced Representation

$$
\mathbf{X} \approx \boldsymbol{\mu} + \sum_{i=1}^{k} \sqrt{\lambda_i} \, \mathbf{v}_i Z_i
$$

where:

- $(\lambda_i, \mathbf{v}_i)$: Eigenvalue/eigenvector pairs
- $Z_i \sim \mathcal{N}(0,1)$: Independent standard normals
- $k \ll d$: Number of retained components

   Variance Captured

$$
\frac{\sum_{i=1}^k \lambda_i}{\sum_{i=1}^d \lambda_i} \times 100\%
$$

Often 90%+ variance captured with $k \sim 5$-$10$ despite $d \sim$ hundreds.

   11.2 Polynomial Chaos Expansion (PCE)

$$
y(\boldsymbol{\xi}) = \sum_{\boldsymbol{\alpha}} c_{\boldsymbol{\alpha}} \Psi_{\boldsymbol{\alpha}}(\boldsymbol{\xi})
$$

where:

- $\boldsymbol{\xi}$: Standard random variables
- $\Psi_{\boldsymbol{\alpha}}$: Multivariate orthogonal polynomials
- $c_{\boldsymbol{\alpha}}$: Coefficients (computed via projection or regression)

| Distribution | Orthogonal Polynomials |
|    --|        |
| Gaussian | Hermite |
| Uniform | Legendre |
| Exponential | Laguerre |
| Beta | Jacobi |

 

  12. Practical Considerations

   12.1 Sample Size Requirements

| Application | Typical $N$ | Notes |
|    -|    -|  -|
| Performance distribution | 1,000–10,000 | 3σ coverage |
| Yield (6σ) | $10^6$–$10^8$ | Importance sampling essential |
| Device physics | $10^4$–$10^6$ particles | Ensemble method |
| Design centering | $10^3$ per iteration | With optimization |
| SSTA | $10^4$–$10^5$ | Per timing path |

   12.2 Parallelization

Monte Carlo is "embarrassingly parallel"—each sample is independent.

   GPU Acceleration

- Critical for device physics MC (millions of particles)
- cuRAND library for CUDA
- Counter-based RNGs (Philox, Threefry) for reproducibility

   Parallel RNG Strategies

| Strategy | Description |
|   -|    -|
| Block splitting | Divide sequence into non-overlapping blocks |
| Leap-frogging | Interleave sequences |
| Independent seeds | Requires large period PRNG |
| Counter-based | Stateless, ideal for parallel |

   12.3 Convergence Diagnostics

   Standard Error Estimation

$$
\hat{\sigma}_{\hat{I}} = \frac{s}{\sqrt{N}}
$$

where $s$ is the sample standard deviation.

   Effective Sample Size (for correlated samples)

$$
N_{\text{eff}} = \frac{N}{1 + 2\sum_{k=1}^{\infty} \rho_k}
$$

where $\rho_k$ is the autocorrelation at lag $k$.

 

  Summary

   Mathematical Domains

| Domain | Key Mathematics |
|  --|     --|
|  Sampling  | Probability distributions, transformations, correlation |
|  Estimation  | Law of Large Numbers, CLT, confidence intervals |
|  Variance reduction  | Importance sampling, stratification, quasi-MC |
|  Device physics  | Boltzmann transport, scattering theory, random walks |
|  Process modeling  | Spatial statistics, Pelgrom scaling, PCA |
|  Yield  | Rare event simulation, percolation theory |
|  Surrogate models  | Regression, Gaussian processes, polynomial chaos |

   Equations Reference

| Concept | Equation |
|   |   -|
| MC Error | $\sigma / \sqrt{N}$ |
| Box-Muller | $Z = \sqrt{-2\ln U_1} \cos(2\pi U_2)$ |
| Cholesky sampling | $\mathbf{X} = \mathbf{L}\mathbf{Z}$, where $\mathbf{\Sigma} = \mathbf{L}\mathbf{L}^T$ |
| Pelgrom mismatch | $\sigma(\Delta V_{th}) = A_{VT} / \sqrt{WL}$ |
| Poisson yield | $Y = e^{-AD}$ |
| Importance sampling | $\hat{I} = \frac{1}{N}\sum \frac{f(x_i)p(x_i)}{q(x_i)}$ |
| Weibull reliability | $F(t) = 1 - \exp[-(t/\eta)^\beta]$ | 