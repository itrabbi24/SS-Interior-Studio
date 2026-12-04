import { ref, computed } from 'vue';

/*
 * Global loading state used to show skeletons on slow connections:
 *  - `requests`: number of GET API calls in flight (api.js increments/decrements; `silent` calls are ignored)
 *  - `routing`:  true while a lazily-loaded page chunk is being downloaded (router.js)
 * Layouts call `startPage()` on navigation; `pageBusy` stays true until both settle.
 */
export const requests = ref(0);
export const routing = ref(false);
const booting = ref(false);
let settleTimer;

export const trackStart = () => { requests.value++; };
export const trackEnd = () => {
    requests.value = Math.max(0, requests.value - 1);
    if (!requests.value) settle();
};
function settle() {
    clearTimeout(settleTimer);
    // small delay lets a page fire follow-up requests before the skeleton is removed
    settleTimer = setTimeout(() => { if (!requests.value && !routing.value) booting.value = false; }, 80);
}
export function startPage() {
    booting.value = true;
    // The page mounts after the out-in page transition (~300ms) and only then requests data,
    // so wait a bit longer before deciding "this page makes no request".
    setTimeout(() => { if (!requests.value && !routing.value) booting.value = false; }, 700);
}
export const pageBusy = computed(() => booting.value || routing.value);
