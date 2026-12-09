# Token cost report (cost-weighted)

- **Raw tokens:** 573.3K (573,303)
- **Cost-weighted:** 189.2K (189,185) cost-equivalent input tokens
- **Overstatement:** raw is **3.03x** the real cost (cache_read bills 0.1x; output 5x). Judge spend by the cost-weighted number.

| Token type | weight | raw | cost-weighted |
|---|---:|---:|---:|
| input_tokens | x1.00 | 133,771 | 133,771 |
| cache_creation_input_tokens | x1.25 | 0 | 0 |
| cache_read_input_tokens | x0.10 | 437,193 | 43,719 |
| output_tokens | x5.00 | 2,339 | 11,695 |

## By skill (cost-weighted, descending)

| Skill | turns | raw | cost-weighted | % of cost |
|---|---:|---:|---:|---:|
| mega-sdd:using-mega-sdd | 5 | 573,303 | 189,185 | 100.0% |

> Cost weights are Opus price ratios relative to 1 uncached input token (input x1, cache_creation x1.25, cache_read x0.1, output x5). The cost-weighted total is a price-faithful unit, not a raw count.
