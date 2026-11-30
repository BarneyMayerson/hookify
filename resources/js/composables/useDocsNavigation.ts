import { inject, provide } from 'vue';
import type { InjectionKey } from 'vue';

type GoTo = (id: string) => unknown;

const docsNavigationKey: InjectionKey<GoTo> = Symbol('docs-navigation');

// The docs page owns the table of contents, so it hands its scroll helper down to the
// sections (for in-page links) instead of every section receiving it as a prop.
export function provideDocsNavigation(goTo: GoTo): void {
  provide(docsNavigationKey, goTo);
}

export function useDocsNavigation(): GoTo {
  const goTo = inject(docsNavigationKey);

  if (!goTo) {
    throw new Error('useDocsNavigation() must be used inside the docs page.');
  }

  return goTo;
}
