const activityEvent = "trackdesk:api-activity";

type ActivityDetail = { active: number };
type FetchWindow = Window & { __trackDeskApiFetchPatched?: boolean };

function isApiRequest(input: RequestInfo | URL): boolean {
  const raw = typeof input === "string" ? input : input instanceof URL ? input.href : input.url;
  try {
    return /\/api(?:\/|$)/i.test(new URL(raw, window.location.href).pathname);
  } catch {
    return /\/api(?:\/|$)/i.test(raw);
  }
}

function publish(active: number) {
  window.dispatchEvent(new CustomEvent<ActivityDetail>(activityEvent, { detail: { active } }));
}

// Install before React effects run so initial route requests are tracked too.
if (typeof window !== "undefined" && !(window as FetchWindow).__trackDeskApiFetchPatched) {
  const target = window as FetchWindow;
  const originalFetch = window.fetch.bind(window);
  let active = 0;
  target.__trackDeskApiFetchPatched = true;
  window.fetch = ((input: RequestInfo | URL, init?: RequestInit) => {
    if (!isApiRequest(input)) return originalFetch(input, init);
    active += 1;
    publish(active);
    return originalFetch(input, init).then(response => {
      if(response.status===503) window.dispatchEvent(new Event("brokerhub:temporary-issue"));
      else if(response.headers.get("content-type")?.includes("application/json")){
        void response.clone().json().then((body:{message?:string})=>{
          if(body.message==="Database connection failed"||body.message==="We're experiencing a temporary issue. Please click Retry to try again.")
            window.dispatchEvent(new Event("brokerhub:temporary-issue"));
        }).catch(()=>{});
      }
      return response;
    }).finally(() => {
      active = Math.max(0, active - 1);
      publish(active);
    });
  }) as typeof window.fetch;
}

export { activityEvent };
