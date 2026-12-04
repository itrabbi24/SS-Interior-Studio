// CMS text helpers. Admins mark an accent word with *asterisks* → rendered as <em> (italic serif accent).
const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);

export const emph = (s) => esc(s).replace(/\*(.+?)\*/g, '<em>$1</em>');
export const plain = (s) => String(s ?? '').replace(/\*/g, '');
export const pad = (n) => String(n).padStart(2, '0');
