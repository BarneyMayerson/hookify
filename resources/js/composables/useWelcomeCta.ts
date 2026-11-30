import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

import { dashboard, login } from '@/routes';

// The primary call to action: the dashboard when signed in, the login page otherwise.
export function useWelcomeCta() {
  const page = usePage();

  return computed(() =>
    page.props.auth.user
      ? { href: dashboard().url, label: 'Go to dashboard' }
      : { href: login().url, label: 'Get started' },
  );
}
