import { Component, type ErrorInfo, type ReactNode } from 'react';

type Props = {
  children: ReactNode;
  routeLabel: string;
};

type State = {
  hasError: boolean;
  errorMessage: string | null;
};

export class RouteErrorBoundary extends Component<Props, State> {
  state: State = {
    hasError: false,
    errorMessage: null,
  };

  static getDerivedStateFromError(error: Error): State {
    return {
      hasError: true,
      errorMessage: error.message || 'This page failed to load.',
    };
  }

  componentDidCatch(error: Error, errorInfo: ErrorInfo) {
    console.error(`Route render failed for ${this.props.routeLabel}.`, error, errorInfo);
  }

  render() {
    if (this.state.hasError) {
      return (
        <main className="app-loading">
          <div className="route-error-panel" role="alert">
            <h1>We couldn&apos;t load this page</h1>
            <p>{this.props.routeLabel} failed to render.</p>
            {this.state.errorMessage ? <p className="route-error-detail">{this.state.errorMessage}</p> : null}
            <button className="ty-btn-primary" onClick={() => window.location.reload()} type="button">
              Reload Page
            </button>
          </div>
        </main>
      );
    }

    return this.props.children;
  }
}
