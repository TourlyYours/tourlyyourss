import type { ReactNode } from 'react';

export function AdminPageHero({
  kicker,
  title,
  description,
  actions,
}: {
  kicker: string;
  title: string;
  description: string;
  actions?: ReactNode;
}) {
  return (
    <section className="traveler-itineraries-hero admin-page-hero">
      <div className="admin-page-hero-copy">
        <p className="traveler-itineraries-kicker">{kicker}</p>
        <h1>{title}</h1>
        <p>{description}</p>
      </div>
      {actions ? <div className="admin-page-hero-actions">{actions}</div> : null}
    </section>
  );
}
