function canUseWindow() {
  return typeof window !== 'undefined';
}

function readStorage<T>(storage: Storage | null, key: string): T | null {
  if (!storage) {
    return null;
  }

  try {
    const raw = storage.getItem(key);

    if (!raw) {
      return null;
    }

    return JSON.parse(raw) as T;
  } catch {
    try {
      storage.removeItem(key);
    } catch {
      // Ignore cleanup failures and fall back to uncached state.
    }

    return null;
  }
}

function writeStorage<T>(storage: Storage | null, key: string, value: T) {
  if (!storage) {
    return;
  }

  try {
    storage.setItem(key, JSON.stringify(value));
  } catch {
    // Ignore storage failures and keep runtime state in memory.
  }
}

function removeStorage(storage: Storage | null, key: string) {
  if (!storage) {
    return;
  }

  try {
    storage.removeItem(key);
  } catch {
    // Ignore storage failures and continue.
  }
}

function getLocalStorage() {
  return canUseWindow() ? window.localStorage : null;
}

function getSessionStorage() {
  return canUseWindow() ? window.sessionStorage : null;
}

export function readLocalJson<T>(key: string) {
  return readStorage<T>(getLocalStorage(), key);
}

export function writeLocalJson<T>(key: string, value: T) {
  writeStorage(getLocalStorage(), key, value);
}

export function removeLocalValue(key: string) {
  removeStorage(getLocalStorage(), key);
}

export function readLocalValue(key: string) {
  const storage = getLocalStorage();

  if (!storage) {
    return null;
  }

  try {
    return storage.getItem(key);
  } catch {
    return null;
  }
}

export function writeLocalValue(key: string, value: string) {
  const storage = getLocalStorage();

  if (!storage) {
    return;
  }

  try {
    storage.setItem(key, value);
  } catch {
    // Ignore storage failures and continue.
  }
}

export function readSessionJson<T>(key: string) {
  return readStorage<T>(getSessionStorage(), key);
}

export function writeSessionJson<T>(key: string, value: T) {
  writeStorage(getSessionStorage(), key, value);
}

export function removeSessionValue(key: string) {
  removeStorage(getSessionStorage(), key);
}
