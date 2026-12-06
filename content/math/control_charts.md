  Control Charts:

 
   1. Overview

Statistical Process Control (SPC) and control charts have been fundamental to semiconductor manufacturing since the industry's inception. Modern semiconductor fabrication involves:

- Over  2000 process steps  with rapidly tightening tolerances
- Sub-nanometer feature sizes requiring atomic-level precision
- High-volume manufacturing where statistical techniques excel

    1.1 Key Objectives of SPC in Semiconductor Fabs

-  Consistent quality : Every chip must be as near identical as possible
-  Early detection : Identify process deviations before defects occur
-  Yield optimization : Reduce waste and improve functional chip percentage
-  Process capability : Ensure processes operate within specification limits



   2. Types of Control Charts

    2.1 Shewhart Charts (X-bar, R, and Individual Charts)

The foundational control chart type, introduced by Walter Shewhart in the 1930s.

     2.1.1 X-bar Chart (Mean Chart)

Monitors the process mean over time using subgroup averages.

 Control Limits: 

$$
UCL_{\bar{X}} = \bar{\bar{X}} + A_2 \bar{R}
$$

$$
LCL_{\bar{X}} = \bar{\bar{X}} - A_2 \bar{R}
$$

Where:

- $\bar{\bar{X}}$ = Grand mean (average of subgroup means)
- $\bar{R}$ = Average range
- $A_2$ = Control chart constant (depends on subgroup size $n$)

| Subgroup Size ($n$) | $A_2$ | $D_3$ | $D_4$ |
|---------------------|-------|-------|-------|
| 2 | 1.880 | 0 | 3.267 |
| 3 | 1.023 | 0 | 2.574 |
| 4 | 0.729 | 0 | 2.282 |
| 5 | 0.577 | 0 | 2.114 |
| 6 | 0.483 | 0 | 2.004 |

     2.1.2 R Chart (Range Chart)

Monitors process variability through subgroup ranges.

 Control Limits: 

$$
UCL_R = D_4 \bar{R}
$$

$$
LCL_R = D_3 \bar{R}
$$

     2.1.3 Individual and Moving Range (I-MR) Chart

Used when subgrouping is impractical (e.g., chemical processes, single-wafer measurements).

 Control Limits for Individuals: 

$$
UCL_X = \bar{X} + 3\frac{\bar{MR}}{d_2}
$$

$$
LCL_X = \bar{X} - 3\frac{\bar{MR}}{d_2}
$$

Where:

- $\bar{MR}$ = Average moving range
- $d_2$ = Control chart constant (1.128 for $n=2$)

     2.1.4 Semiconductor Applications

- Photoresist thickness monitoring during spin coating
- Critical dimension (CD) measurements after lithography
- Film thickness after CVD/PVD deposition
- Etch depth and uniformity
- Overlay alignment measurements

     2.1.5 Limitations

- Large shift detection: Excellent for shifts $\geq 2\sigma$
- Small shift detection: Poor performance
  - Average Run Length (ARL) for $1\sigma$ shift:  ~44 subgroups 
  - This delay is unacceptable for tight semiconductor tolerances



    2.2 EWMA (Exponentially Weighted Moving Average) Charts

EWMA charts use exponentially decreasing weights on historical data, making them sensitive to small, gradual drifts.

     2.2.1 EWMA Statistic

$$
Z_t = \lambda X_t + (1 - \lambda) Z_{t-1}
$$

Where:

- $Z_t$ = EWMA statistic at time $t$
- $X_t$ = Observation at time $t$
- $\lambda$ = Smoothing parameter ($0 < \lambda \leq 1$)
- $Z_0 = \mu_0$ (target mean)

Typical value: $\lambda = 0.2$ (20% current, 80% history)

     2.2.2 Control Limits

$$
UCL = \mu_0 + L\sigma\sqrt{\frac{\lambda}{2-\lambda}\left[1-(1-\lambda)^{2t}\right]}
$$

$$
LCL = \mu_0 - L\sigma\sqrt{\frac{\lambda}{2-\lambda}\left[1-(1-\lambda)^{2t}\right]}
$$

At steady state (large $t$):

$$
UCL = \mu_0 + L\sigma\sqrt{\frac{\lambda}{2-\lambda}}
$$

$$
LCL = \mu_0 - L\sigma\sqrt{\frac{\lambda}{2-\lambda}}
$$

Where:

- $L$ = Control limit width factor (typically 2.7-3.0)
- $\sigma$ = Process standard deviation

     2.2.3 Performance

| Shift Size | Shewhart ARL | EWMA ARL ($\lambda=0.2$) |
|------------|--------------|--------------------------|
| $0\sigma$ (in-control) | 370 | 370 |
| $0.5\sigma$ | 155 | 26 |
| $1.0\sigma$ | 44 | 10 |
| $1.5\sigma$ | 15 | 5 |
| $2.0\sigma$ | 6 | 3 |

     2.2.4 Semiconductor Applications

- Detecting gradual chamber conditioning effects
- Monitoring consumable wear (e.g., electrode erosion)
- Process drift in CVD/PVD deposition rates
- Photolithography focus and dose drift



    2.3 CUSUM (Cumulative Sum) Charts

CUSUM charts accumulate deviations from target, providing optimal detection for sustained shifts.

     2.3.1 Tabular CUSUM

Two one-sided statistics:

 Upper CUSUM (detecting upward shifts): 

$$
C_t^+ = \max\left[0, X_t - (\mu_0 + K) + C_{t-1}^+\right]
$$

 Lower CUSUM (detecting downward shifts): 

$$
C_t^- = \max\left[0, (\mu_0 - K) - X_t + C_{t-1}^-\right]
$$

Where:

- $K$ = Reference value (slack value), typically $K = \frac{\delta}{2}\sigma$
- $\delta$ = Shift size to detect (in standard deviation units)
- $H$ = Decision interval (control limit)

 Out-of-control signal:  When $C_t^+ > H$ or $C_t^- > H$

     2.3.2 Standardized Form

$$
C_t^+ = \max\left[0, Z_t - k + C_{t-1}^+\right]
$$

$$
C_t^- = \max\left[0, -Z_t - k + C_{t-1}^-\right]
$$

Where:

- $Z_t = \frac{X_t - \mu_0}{\sigma}$ (standardized observation)
- $k$ = Reference value (typically 0.5)
- $h$ = Decision interval (typically 4-5)

     2.3.3 Optimal Design Parameters

For detecting a shift of $\delta$ standard deviations:

$$
k = \frac{\delta}{2}
$$

Common design: $k = 0.5$, $h = 5$ (for $1\sigma$ shift detection)

     2.3.4 Semiconductor Applications

- Wafer defect monitoring (compound Poisson distributions)
- Equipment degradation trends
- Batch-to-batch consistency monitoring
- Long-term process stability assessment



    2.4 Multivariate Control Charts (Hotelling's T²)

Critical for semiconductor manufacturing where multiple correlated parameters must be monitored simultaneously.

     2.4.1 The Multivariate Problem

When monitoring $p$ correlated variables independently:

- False alarm rate inflates: $\alpha_{family} = 1 - (1-\alpha)^p$
- Example: 10 variables at $\alpha = 0.0027$ → Family $\alpha = 0.027$ (10× increase)
- Subtle correlational shifts may be missed

     2.4.2 Hotelling's T² Statistic

$$
T^2 = (\mathbf{x} - \bar{\mathbf{x}})' \mathbf{S}^{-1} (\mathbf{x} - \bar{\mathbf{x}})
$$

Where:

- $\mathbf{x}$ = Observation vector $(x_1, x_2, \ldots, x_p)'$
- $\bar{\mathbf{x}}$ = Mean vector
- $\mathbf{S}$ = Sample covariance matrix

     2.4.3 Covariance Matrix

$$
\mathbf{S} = \begin{bmatrix}
s_{11} & s_{12} & \cdots & s_{1p} \\
s_{21} & s_{22} & \cdots & s_{2p} \\
\vdots & \vdots & \ddots & \vdots \\
s_{p1} & s_{p2} & \cdots & s_{pp}
\end{bmatrix}
$$

Where $s_{ij} = \text{Cov}(X_i, X_j)$ and $s_{ii} = \text{Var}(X_i)$

     2.4.4 Control Limits

 Phase I (Establishing Control): 

$$
UCL = \frac{p(m-1)(m+1)}{m(m-p)} F_{\alpha, p, m-p}
$$

 Phase II (Monitoring): 

$$
UCL = \frac{p(m+1)(n-1)}{mn - m - p + 1} F_{\alpha, p, mn-m-p+1}
$$

Where:

- $p$ = Number of variables
- $m$ = Number of subgroups
- $n$ = Subgroup size
- $F_{\alpha, \nu_1, \nu_2}$ = F-distribution critical value

     2.4.5 Squared Prediction Error (SPE)

Also called Q-statistic, detects when the correlation structure breaks:

$$
SPE = \sum_{i=k+1}^{p} t_i^2 = \mathbf{x}'(\mathbf{I} - \mathbf{P}_k\mathbf{P}_k')\mathbf{x}
$$

Where:

- $\mathbf{P}_k$ = Principal component loading matrix (first $k$ components)
- $t_i$ = Score for principal component $i$

     2.4.6 Semiconductor Applications

-  Plasma Etch Monitoring: 
  - Etch rate
  - Etch uniformity
  - Selectivity to photoresist
  - Selectivity to oxide
  - Chamber pressure
  - RF power

-  CVD Process Control: 
  - Deposition rate
  - Film uniformity
  - Film stress
  - Refractive index
  - Gas flow rates

-  Lithography Monitoring: 
  - Focus
  - Dose
  - Overlay X and Y
  - CD uniformity



    2.5 Attribute Charts

Used for discrete data like defect counts and pass/fail results.

     2.5.1 C Chart (Defect Count)

For constant sample size, monitoring total defects.

$$
UCL_C = \bar{c} + 3\sqrt{\bar{c}}
$$

$$
LCL_C = \max\left[0, \bar{c} - 3\sqrt{\bar{c}}\right]
$$

Based on Poisson distribution assumption.

     2.5.2 U Chart (Defects per Unit)

For variable sample size:

$$
UCL_U = \bar{u} + 3\sqrt{\frac{\bar{u}}{n}}
$$

$$
LCL_U = \max\left[0, \bar{u} - 3\sqrt{\frac{\bar{u}}{n}}\right]
$$

Where $\bar{u}$ = average defects per inspection unit.

     2.5.3 Handling Defect Clustering

Standard Poisson assumption often fails in semiconductor manufacturing due to defect clustering.

 Negative Binomial (Poisson-Gamma) Model: 

$$
P(X = k) = \binom{k + r - 1}{k} p^r (1-p)^k
$$

Where:

- $r$ = Shape parameter (clustering degree)
- $p$ = Success probability
- Variance $> $ Mean (overdispersion)

Modified control limits account for this extra variability.



   3. Detection Rules

    3.1 Western Electric Rules

Original four rules for detecting out-of-control conditions:

| Rule | Description | Probability |
|------|-------------|-------------|
|  Rule 1  | One point beyond $\pm 3\sigma$ | 0.0027 |
|  Rule 2  | 2 of 3 consecutive points beyond $\pm 2\sigma$ (same side) | 0.0046 |
|  Rule 3  | 4 of 5 consecutive points beyond $\pm 1\sigma$ (same side) | 0.0053 |
|  Rule 4  | 8 consecutive points on same side of centerline | 0.0039 |

     3.1.1 Zone Classification

┌─────────────────────────────────────────────────────────────┐
│                                                             │
├───── UCL ─────────────────────────────────────────────  +3σ │
│                     Zone A (2σ to 3σ)                       │
├ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─   +2σ   │
│                     Zone B (1σ to 2σ)                       │
├ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─   +1σ   │
│                     Zone C (0σ to 1σ)                       │ 
├═════ CL ══════════════════════════════════════════════ Mean │
│                     Zone C (0σ to -1σ)                      │
├ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─   -1σ   │
│                     Zone B (-1σ to -2σ)                     │
├ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─   -2σ   │
│                     Zone A (-2σ to -3σ)                     │
├───── LCL ─────────────────────────────────────────────  -3σ │
└─────────────────────────────────────────────────────────────┘

    3.2 Nelson Rules

Lloyd S. Nelson expanded Western Electric rules to eight rules with more uniform detection probabilities:

| Rule | Pattern | Description |
|------|---------|-------------|
|  1  | Single outlier | One point beyond $\pm 3\sigma$ |
|  2  | Shift | Nine consecutive points on same side of mean |
|  3  | Trend | Six consecutive points steadily increasing or decreasing |
|  4  | Oscillation | Fourteen points alternating up and down |
|  5  | Zone A violation | Two of three consecutive points beyond $\pm 2\sigma$ (same side) |
|  6  | Zone B violation | Four of five consecutive points beyond $\pm 1\sigma$ (same side) |
|  7  | Stratification | Fifteen consecutive points within $\pm 1\sigma$ |
|  8  | Mixture | Eight consecutive points outside $\pm 1\sigma$ (both sides) |

     3.2.1 Rule Application Guidance

-  Rule 1 : Always apply — fundamental out-of-control detection
-  Rules 2, 5, 6 : Add for enhanced sensitivity to small shifts
-  Rule 3 : Useful for detecting drift/trends
-  Rule 4 : Detects systematic oscillation (e.g., tool cycling)
-  Rule 7 : Indicates stratified subgroups or measurement issues
-  Rule 8 : Suggests mixture of two processes



   4. Process Capability Metrics

    4.1 Process Capability Index ($C_p$)

Measures potential capability (process spread vs. specification width):

$$
C_p = \frac{USL - LSL}{6\sigma}
$$

Where:

- $USL$ = Upper Specification Limit
- $LSL$ = Lower Specification Limit
- $\sigma$ = Process standard deviation

    4.2 Process Capability Index ($C_{pk}$)

Measures actual capability (accounts for process centering):

$$
C_{pk} = \min\left[\frac{USL - \mu}{3\sigma}, \frac{\mu - LSL}{3\sigma}\right]
$$

Alternatively:

$$
C_{pk} = C_p(1 - k)
$$

Where $k = \frac{|T - \mu|}{(USL - LSL)/2}$ and $T$ = target value.

    4.3 Interpretation Guide

| $C_{pk}$ Value | Interpretation | PPM Defective |
|----------------|----------------|---------------|
| < 1.00 | Not capable | > 2,700 |
| 1.00 | Minimally capable | 2,700 |
| 1.33 | Capable | 63 |
| 1.50 | Good | 6.8 |
| 1.67 | Very good | 0.57 |
| 2.00 | Excellent (Six Sigma) | 0.002 |

    4.4 Semiconductor Industry Standards

-  Minimum requirement : $C_{pk} \geq 1.33$
-  Automotive/critical applications : $C_{pk} \geq 1.67$
-  Leading-edge processes : $C_{pk} \geq 2.00$



   5. Average Run Length (ARL)

    5.1 Definition

ARL is the expected number of samples until a signal is generated.

    5.2 In-Control ARL ($ARL_0$)

$$
ARL_0 = \frac{1}{\alpha}
$$

Where $\alpha$ = false alarm probability.

For $3\sigma$ limits: $ARL_0 = \frac{1}{0.0027} \approx 370$

    5.3 Out-of-Control ARL ($ARL_1$)

For Shewhart chart detecting shift of $\delta$ standard deviations:

$$
ARL_1 = \frac{1}{1 - \beta}
$$

Where $\beta$ = probability of not detecting the shift (Type II error).

$$
\beta = \Phi(3 - \delta) - \Phi(-3 - \delta)
$$

    5.4 ARL Comparison for Different Charts

| Shift ($\delta\sigma$) | Shewhart | EWMA ($\lambda=0.2$) | CUSUM ($k=0.5$, $h=5$) |
|------------------------|----------|----------------------|------------------------|
| 0.0 | 370 | 370 | 465 |
| 0.25 | 281 | 77 | 139 |
| 0.50 | 155 | 26 | 38 |
| 0.75 | 81 | 14 | 17 |
| 1.00 | 44 | 10 | 10 |
| 1.50 | 15 | 5 | 5 |
| 2.00 | 6 | 3 | 3 |
| 3.00 | 2 | 1.5 | 2 |



   6. Semiconductor-Specific Challenges

    6.1 Scale Challenge

- Modern fabs may have  millions of control charts  running simultaneously
- Humanly impossible to synthesize all information
- Requires intelligent prioritization and automated alarm management

    6.2 Non-Normal Distributions

Many semiconductor processes produce non-Gaussian data:

- Particle counts (Poisson/negative binomial)
- Defect densities (compound Poisson)
- Yield distributions (beta/binomial)
- Film stress (potentially bimodal)

 Solutions: 

- Transform data (Box-Cox, log transform)
- Use distribution-specific control limits
- Apply nonparametric methods
- Use "effective standard deviations"

    6.3 Autocorrelation

Sequential measurements often correlated:

- Batch effects
- Tool conditioning
- Time-series dependencies

 Impact:  Control limits may be too tight, increasing false alarms.

 Solutions: 

- Increase sampling interval
- Apply time-series models (ARIMA)
- Use residual charts
- EWMA with adjusted $\lambda$

    6.4 Multivariate Dependencies

Semiconductor processes involve highly correlated parameters:

- Gas flows and chamber pressure
- RF power and etch rate
- Temperature and deposition rate

 Solution:  Multivariate SPC (Hotelling T², PCA-based monitoring)

    6.5 Real-Time Monitoring Requirements

- Wafer-to-wafer variation must be detected immediately
- Cannot wait for lot completion
- Equipment sensors provide real-time data streams

 Solution:  Real-time SPC with time-series filtering and multivariate analysis



   7. Integration with Advanced Process Control

    7.1 Fault Detection and Classification (FDC)

- Real-time equipment health monitoring
- Uses equipment sensor data
- Complements SPC with instant fault detection

    7.2 Run-to-Run (R2R) Control

Combines SPC with feedback control:

$$
u_{k+1} = u_k + G(y_k - T)
$$

Where:

- $u_k$ = Control input at run $k$
- $y_k$ = Output measurement at run $k$
- $T$ = Target value
- $G$ = Controller gain

    7.3 Model-Based SPC

Uses process models to predict expected behavior:

$$
e_k = y_k - \hat{y}_k
$$

Control charts monitor residuals $e_k$ rather than raw measurements.



   8. Implementation Best Practices

    8.1 Chart Selection Guidelines

| Process Characteristic | Recommended Chart |
|------------------------|-------------------|
| Large sudden shifts (>2σ) | Shewhart (X-bar, R) |
| Small sustained shifts (<1σ) | EWMA or CUSUM |
| Gradual drift | EWMA |
| Multiple correlated parameters | Hotelling T² |
| Defect counts with clustering | Modified CUSUM/EWMA |
| Real-time equipment monitoring | Multivariate SPC + FDC |

    8.2 Control Limit Guidelines

- Use at least 20-25 subgroups to establish limits
- Re-evaluate limits after process changes
- Avoid "limit shopping" (adjusting to hide signals)
- Document baseline conditions

    8.3 Rule Selection Strategy

-  Start with Rule 1 only  — sufficient for most cases
-  Add Rules 2, 5, 6  for enhanced small-shift sensitivity
-  Avoid excessive rules  — increases false alarm rate
-  Validate rule effectiveness  before production use

    8.4 Avoiding Common Pitfalls

-  Too many charts : Leads to alarm fatigue
-  Inherited charts from prior nodes : May not be relevant
-  Tight limits without validation : Excessive false alarms
-  Ignoring correlation : Leads to missed multivariate shifts
-  Static limits on drifting processes : Requires periodic updates



   9. Further Research:

    9.1 Foundational

- Control of Quality of Manufactured Product
- Statistical Quality Control

    9.2 Semiconductor

- Manufacturing and Process Control
- Statistical Methods




   Constants:

    A.1 Constants for X-bar and R Charts

| $n$ | $A_2$ | $d_2$ | $D_3$ | $D_4$ |
|-----|-------|-------|-------|-------|
| 2 | 1.880 | 1.128 | 0.000 | 3.267 |
| 3 | 1.023 | 1.693 | 0.000 | 2.574 |
| 4 | 0.729 | 2.059 | 0.000 | 2.282 |
| 5 | 0.577 | 2.326 | 0.000 | 2.114 |
| 6 | 0.483 | 2.534 | 0.000 | 2.004 |
| 7 | 0.419 | 2.704 | 0.076 | 1.924 |
| 8 | 0.373 | 2.847 | 0.136 | 1.864 |
| 9 | 0.337 | 2.970 | 0.184 | 1.816 |
| 10 | 0.308 | 3.078 | 0.223 | 1.777 |

    A.2 EWMA Design Parameters

| Target $ARL_0$ | $\lambda$ | $L$ |
|----------------|-----------|-----|
| 250 | 0.05 | 2.492 |
| 370 | 0.05 | 2.615 |
| 500 | 0.05 | 2.720 |
| 250 | 0.10 | 2.704 |
| 370 | 0.10 | 2.814 |
| 500 | 0.10 | 2.907 |
| 250 | 0.20 | 2.860 |
| 370 | 0.20 | 2.962 |
| 500 | 0.20 | 3.047 |



   Probability Calculations:

    B.1 Normal Distribution Probabilities for Control Charts

$$
P(Z > z) = 1 - \Phi(z)
$$

| $z$ | $P(Z > z)$ | Interpretation |
|-----|------------|----------------|
| 1.0 | 0.1587 | Outside $\pm 1\sigma$: 31.7% |
| 2.0 | 0.0228 | Outside $\pm 2\sigma$: 4.55% |
| 3.0 | 0.00135 | Outside $\pm 3\sigma$: 0.27% |

    B.2 Run Rule Probabilities

Probability of $k$ consecutive points on same side:

$$
P = \left(\frac{1}{2}\right)^k
$$

| $k$ points | Probability | 1/Probability |
|------------|-------------|---------------|
| 7 | 0.0078 | 128 |
| 8 | 0.0039 | 256 |
| 9 | 0.0020 | 512 |