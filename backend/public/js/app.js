(function () {
    const { useState } = React;
    const { createRoot } = ReactDOM;

    const config = window.APP_CONFIG || {};
    const baseUrl = config.baseUrl || '';
    const apiEndpoint = baseUrl + '/api/shorten.php';

    function App() {
        const [url, setUrl] = useState('');
        const [loading, setLoading] = useState(false);
        const [error, setError] = useState('');
        const [shortUrl, setShortUrl] = useState('');

        async function handleSubmit(event) {
            event.preventDefault();
            setError('');
            setShortUrl('');

            const trimmed = url.trim();
            if (!trimmed) {
                setError('Please enter a URL.');
                return;
            }

            setLoading(true);

            try {
                const response = await fetch(apiEndpoint, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ url: trimmed })
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || 'Unable to shorten the URL.');
                }

                setShortUrl(data.shortUrl);
            } catch (err) {
                setError(err.message || 'Unexpected error occurred.');
            } finally {
                setLoading(false);
            }
        }

        return React.createElement(
            'div',
            { className: 'wrapper' },
            React.createElement('h1', null, 'Short URL Generator'),
            React.createElement(
                'p',
                { className: 'subtitle' },
                'Paste a long link to get a shareable short URL.'
            ),
            React.createElement(
                'form',
                { onSubmit: handleSubmit, noValidate: true },
                React.createElement('input', {
                    type: 'url',
                    placeholder: 'https://example.com/some/very/long/link',
                    value: url,
                    onChange: (e) => setUrl(e.target.value),
                    required: true
                }),
                React.createElement(
                    'button',
                    { type: 'submit', disabled: loading },
                    loading ? 'Shortening...' : 'Shorten'
                ),
                React.createElement(
                    'p',
                    { className: 'error' },
                    error
                )
            ),
            React.createElement(
                'div',
                {
                    className: shortUrl ? 'result success' : 'result',
                    style: { display: shortUrl ? 'block' : 'none' }
                },
                React.createElement('p', null, 'Your short link:'),
                React.createElement(
                    'p',
                    null,
                    React.createElement(
                        'strong',
                        null,
                        React.createElement(
                            'a',
                            {
                                href: shortUrl || '#',
                                target: '_blank',
                                rel: 'noopener noreferrer'
                            },
                            shortUrl
                        )
                    )
                )
            ),
            React.createElement(
                'p',
                { className: 'footer' },
                'New links redirect instantly. Share responsibly.'
            )
        );
    }

    const rootElement = document.getElementById('root');
    if (rootElement) {
        createRoot(rootElement).render(React.createElement(App));
    }
})();
