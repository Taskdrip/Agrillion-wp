// Intercept all global fetches to attach the JWT token automatically
// This allows the generated @workspace/api-client-react hooks to work seamlessly
const originalFetch = window.fetch;

window.fetch = async (input: RequestInfo | URL, init?: RequestInit) => {
  const token = localStorage.getItem('agrillion_token');
  
  let headers = new Headers(init?.headers);
  
  if (token) {
    headers.set('Authorization', `Bearer ${token}`);
  }

  // Ensure content type is JSON if there's a body and it's not set
  if (init?.body && !headers.has('Content-Type') && typeof init.body === 'string') {
    headers.set('Content-Type', 'application/json');
  }

  const modifiedInit = {
    ...init,
    headers
  };

  return originalFetch(input, modifiedInit);
};
