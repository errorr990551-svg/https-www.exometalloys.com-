// Cloudflare Worker "exomet": sends the inquiry emails of www.exometalloys.com through Resend.
// The Resend key is the secret RESEND_API_KEY in Cloudflare. It is never in this code.
// Only the website can use this Worker: it signs each request with a private key that stays on
// the web server, and SITE_PUBLIC_KEY in wrangler.jsonc checks the signature.

const FROM = "EXOMET ALLOYS <no-reply@inquiry.errorr.in>";
const MAX_AGE = 300; // seconds a signed request stays valid
const MAX_SIZE = 100_000;

const json = (status, data) =>
  new Response(JSON.stringify(data), {
    status,
    headers: { "Content-Type": "application/json", "Cache-Control": "no-store" },
  });

const bytes = (base64) => Uint8Array.from(atob(base64), (c) => c.charCodeAt(0));

async function signedByWebsite(request, body, publicKey) {
  const time = request.headers.get("X-Time") || "";
  if (!/^\d{10}$/.test(time) || Math.abs(Date.now() / 1000 - Number(time)) > MAX_AGE) return false;
  try {
    const algorithm = { name: "RSASSA-PKCS1-v1_5", hash: "SHA-256" };
    const key = await crypto.subtle.importKey("spki", bytes(publicKey), algorithm, false, ["verify"]);
    const signature = bytes(request.headers.get("X-Signature") || "");
    return await crypto.subtle.verify(algorithm, key, signature, new TextEncoder().encode(`${time}.${body}`));
  } catch {
    return false;
  }
}

export default {
  async fetch(request, env) {
    // Open the Worker's address in a browser to see if the key is in place
    if (request.method === "GET") {
      return json(200, { service: "exomet inquiry emails", resend_key_saved: Boolean(env.RESEND_API_KEY) });
    }
    if (request.method !== "POST") return json(405, { message: "Method not allowed" });

    const body = await request.text();
    if (body.length > MAX_SIZE) return json(413, { message: "The email is too large." });
    if (!(await signedByWebsite(request, body, env.SITE_PUBLIC_KEY))) {
      return json(403, { message: "The request does not come from the website." });
    }
    if (!env.RESEND_API_KEY) {
      return json(500, { message: "The secret RESEND_API_KEY is missing in Cloudflare." });
    }

    let mail;
    try {
      mail = JSON.parse(body);
    } catch {
      return json(400, { message: "The email could not be read." });
    }
    try {
      const answer = await fetch("https://api.resend.com/emails", {
        method: "POST",
        headers: { Authorization: `Bearer ${env.RESEND_API_KEY.trim()}`, "Content-Type": "application/json" },
        body: JSON.stringify({ ...mail, from: FROM }),
      });
      const text = await answer.text();
      if (!answer.ok) console.error("Resend refused an email:", answer.status, text.slice(0, 500));
      return new Response(text, { status: answer.status, headers: { "Content-Type": "application/json" } });
    } catch (error) {
      console.error("Resend could not be reached:", error);
      return json(502, { message: "Resend could not be reached." });
    }
  },
};
