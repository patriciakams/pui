import { statusBadgeClasses, statusBadgeLabel } from '../utils/statusBadges';

export default function StatusBadge({ status }) {
  const classes = statusBadgeClasses[status] ?? statusBadgeClasses.EN_ATTENTE;
  const label = statusBadgeLabel[status] ?? status;

  return (
    <span className={`inline-flex items-center gap-2 rounded-full border px-3 py-1 text-xs font-semibold uppercase tracking-wide ${classes}`}>
      {label}
    </span>
  );
}
