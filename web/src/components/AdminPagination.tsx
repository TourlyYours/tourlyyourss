type PaginationMeta = {
  current_page: number;
  from: number | null;
  last_page: number;
  path: string;
  per_page: number;
  to: number | null;
  total: number;
};

function Chevron({ direction }: { direction: 'left' | 'right' }) {
  return (
    <svg aria-hidden="true" className="admin-pagination-icon" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
      {direction === 'left' ? <path d="m15 18-6-6 6-6" /> : <path d="m9 6 6 6-6 6" />}
    </svg>
  );
}

export function AdminPagination({
  meta,
  label,
  onPageChange,
}: {
  meta: PaginationMeta;
  label: string;
  onPageChange: (page: number) => void;
}) {
  const canGoPrevious = meta.current_page > 1;
  const canGoNext = meta.current_page < meta.last_page;

  return (
    <div className="admin-pagination">
      <span className="admin-pagination-summary">{label}</span>
      <div className="admin-pagination-controls">
        <button
          aria-label="Previous page"
          className="admin-pagination-button"
          disabled={!canGoPrevious}
          onClick={() => onPageChange(meta.current_page - 1)}
          type="button"
        >
          <Chevron direction="left" />
        </button>
        <span className="admin-pagination-page">Page {meta.current_page} of {Math.max(meta.last_page, 1)}</span>
        <button
          aria-label="Next page"
          className="admin-pagination-button"
          disabled={!canGoNext}
          onClick={() => onPageChange(meta.current_page + 1)}
          type="button"
        >
          <Chevron direction="right" />
        </button>
      </div>
    </div>
  );
}
