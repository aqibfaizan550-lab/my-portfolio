class RestClient {
    static GetRequest(getUrl) {
        return fetch(getUrl)
            .then(res => res.ok ? res.json() : null)
            .catch(error => {
                console.error("API Error:", error);
                return null;
            });
    }

    static async PostRequest(postUrl, postJson) {
            try {
                const response = await fetch(postUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(postJson),
                });

                // Parse JSON response safely (handles both success and error payloads)
                let data = null;
                try {
                    data = await response.json();
                } catch (e) {
                    data = null;
                }

                if (!response.ok) {
                    // Mirrors axios behavior: returns error response data if available
                    return data;
                }

                return data;
            } catch (error) {
                return null;
            }
    }

}

export default RestClient;