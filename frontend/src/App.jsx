import { useState } from 'react';
import './App.css';

const apiBase =
  import.meta.env.VITE_API_BASE_URL?.replace(/\/+$/, '') || 'http://localhost/testing/backend';
const shortBase =
  import.meta.env.VITE_SHORT_BASE_URL?.replace(/\/+$/, '') || '';

async function shortenUrl(url) {
  const response = await fetch(`${apiBase}/api/shorten.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ url })
  });

  const data = await response.json();

  if (!response.ok) {
    throw new Error(data.error || 'Unable to shorten the URL.');
  }

  return data;
}

export default function App() {
  const [input, setInput] = useState('');
  const [shortLink, setShortLink] = useState('');
  const [shortCode, setShortCode] = useState('');
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);

  async function handleSubmit(event) {
    event.preventDefault();
    setError('');
    setShortLink('');
    setShortCode('');

    const trimmed = input.trim();
    if (!trimmed) {
      setError('Please enter a URL.');
      return;
    }

    setLoading(true);

    try {
      const { shortUrl, code } = await shortenUrl(trimmed);
      const displayUrl =
        shortBase !== '' ? `${shortBase}/${code}` : shortUrl;
      setShortLink(displayUrl);
      setShortCode(code);
    } catch (err) {
      setError(err.message || 'Unexpected error occurred.');
    } finally {
      setLoading(false);
    }
  }

  return (
    <div className="wrapper">
      <h1>Short URL Generator</h1>
      <p className="subtitle">Paste a long link to get a shareable short URL.</p>
      <form onSubmit={handleSubmit} noValidate>
        <input
          type="url"
          placeholder="https://example.com/some/very/long/link"
          value={input}
          onChange={(event) => setInput(event.target.value)}
          required
        />
        <button type="submit" disabled={loading}>
          {loading ? 'Shortening...' : 'Shorten'}
        </button>
        <p className="error">{error}</p>
      </form>

      <div className={`result${shortLink ? ' success' : ''}`}>
        {shortLink ? (
          <>
            <p>Your short link:</p>
            <p>
              <strong>
                <a href={shortLink} target="_blank" rel="noopener noreferrer">
                  {shortCode}
                </a>
              </strong>
            </p>
          </>
        ) : null}
      </div>

      <p className="footer">New links redirect instantly. Share responsibly.</p>
    </div>
  );
}
