import {
  readLocalJson,
  readLocalValue,
  removeLocalValue,
  writeLocalJson,
  writeLocalValue,
} from '../lib/browserStorage';

const TOKEN_KEY = 'tourlyyours.jwt';
const USER_KEY = 'tourlyyours.user';

export function getStoredToken() {
  return readLocalValue(TOKEN_KEY);
}

export function storeToken(token: string) {
  writeLocalValue(TOKEN_KEY, token);
}

export function clearStoredToken() {
  removeLocalValue(TOKEN_KEY);
}

export function getStoredUser<T>() {
  return readLocalJson<T>(USER_KEY);
}

export function storeUser<T>(user: T) {
  writeLocalJson(USER_KEY, user);
}

export function clearStoredUser() {
  removeLocalValue(USER_KEY);
}
