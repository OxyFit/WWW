## Lifetime BMI & body-composition analytics

BMI Analytics stores a permanent, chronological measurement history per member instead of a single latest value. Each measurement can record height, weight, calculated BMI, waist, hip, waist-to-hip ratio (WHR), body fat, lean mass, muscle mass, body water, bone mass, resting heart rate, blood pressure (authorised staff only), configurable extra measurements, measurement date/time, display units, notes, recorded-by, assigned trainer, source and device/method.

## Recording measurements

- Measurements are added from the **BMI Analytics** module by authorised staff/trainers, or by members when tenant policy allows self-recording.
- Repeat entries for the same member and same date update that day's record (history/audit is retained) instead of creating duplicates, while different dates remain separate lifetime records.
- Members can edit/delete only their own records and only when policy permits; staff actions remain scoped to their organisation and branch.
- Blood pressure entered by staff is hidden from member responses when the tenant policy hides it, and fields unavailable to the caller are never returned by the API.

## Formulas, units and precision

All figures are calculated and normalised on the server; missing inputs are never guessed or invented. Supported conversions and formulas include:

```
BMI = weight (kg) / height (m)²
WHR = waist (cm) / hip (cm)
Lean body mass (when body fat % and weight are supplied) = weight × (1 − body fat % / 100)
```

- Height inputs: cm, m, inches or feet/inches.
- Weight inputs: kg or pounds.
- Values are validated for numeric range and precision before storage; derived values such as BMI, WHR and lean mass are stored/derived consistently and labelled as derived where applicable.
- Sources are restricted to `manual`, `trainer`, `member`, `device`, `clinic` and `import`, with a free-text device/method such as a scale or analyser model.

## Categories, age interpretation and limitations

Adult BMI values are grouped into recognised screening categories (underweight, healthy range, overweight, obesity classes). Every classification carries a clear caveat that BMI is a screening indicator only and is not a medical diagnosis.

For children and adolescents (under 18 on the measurement date), adult cut-offs are not used. The result is labelled for paediatric/age-specific review using BMI-for-age percentiles with a clinician or trainer.

Because BMI does not distinguish muscle from fat or capture fat distribution, the workspace also shows body-composition and waist/hip trends, reference guidance and limitations so figures are interpreted alongside clinical context.

## Charts, comparisons, goals and history

The BMI workspace provides:

- lifetime measurement history table with date/time, source, device, recorder and notes
- dynamic graphs for BMI, weight, body fat, lean/muscle mass, body water, bone mass and waist/hip trends
- monthly, quarterly and yearly comparisons and period-over-period deltas
- member goals (target BMI/weight/waist or body-fat goals) with status and cancellation history
- immutable record audit timeline showing who changed what and why
- CSV export (member self-download and authorised staff export) and a printable history view
- date-range, member and branch filters with clear empty states

## Tenant policy and privacy

Managers control per-tenant BMI settings:

- allow members to record their own measurements
- allow members to edit/delete their own records
- show trainer comments to members
- show staff-recorded blood pressure to members

Only managers can change these settings; member attempts return `403`. Members can view only their own measurements, goals, comments and audit history. Trainers can access a member's BMI data only when assigned or explicitly permitted. Managers and administrators are scoped by organisation and branch, and cross-tenant/cross-branch access is rejected server-side. Print/export and policy changes are audit logged.
