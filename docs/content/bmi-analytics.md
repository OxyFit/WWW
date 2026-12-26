## Monthly BMI analytics

BMI tracking records height, weight, calculated BMI, measurement date, optional waist/body-fat measurements, notes and the recording trainer. Measurements are stored per member per date, and repeat entries for the same member and date update the existing record rather than creating duplicates.

## Formula and precision

BMI is calculated server-side using the standard formula:

```
BMI = Weight (kg) / Height (m)²
```

Height and weight are normalised to metric (cm/kg) for storage and calculation with consistent rounding. Metric and imperial inputs are supported:

- height: cm, m, inches or feet/inches
- weight: kg or pounds

## Categories and screening caveat

Adult BMI values are grouped into recognised screening categories (underweight, healthy range, overweight, obesity classes). Every classification carries a clear caveat that BMI is a screening indicator only and is not a medical diagnosis.

For children and adolescents (under 18 on the measurement date), adult cut-offs are not used. The result is labelled as needing age-specific assessment and directs the user to BMI-for-age percentile review with a clinician or trainer.

## History, charts and summaries

The BMI workspace provides:

- chronological monthly history and a table of all measurements
- interactive BMI and weight-trend charts rendered from stored records
- date-range filters and per-member selection
- current vs previous comparison with BMI and weight deltas
- summary cards and classification labels

## Units, preferences and export

Users can save BMI display preferences per account (metric or imperial, locale and date format). Authorised users can export BMI history to CSV, and export/download actions are audit logged.

## Privacy and access control

- Members can view and record only their own BMI measurements.
- Trainers can access a member's BMI data only when they have an active assignment with that member (or an explicit permission), within their organisation.
- Managers and administrators are scoped by organisation and branch.
- Cross-tenant and cross-branch access is rejected server-side.
- BMI actions are written to the audit log.
