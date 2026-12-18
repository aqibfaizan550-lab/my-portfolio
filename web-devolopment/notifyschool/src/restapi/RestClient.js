import axios from 'axios';

class RestClient {
    static GetRequest = (getUrl) => {
        return axios.get(getUrl).then(response => {
            return response.data;
        }).catch(error => {
            return null;
        })
    }

    static PostRequest = (postUrl, postJson) => {
        let config = {
            headers: {
                'Content-Type': 'application/json', // Yeh application/json hona chahiye
            }
        }

        return axios.post(postUrl, postJson, config).then(response => {
            return response.data;
        }).catch(error => {
            return error.response ? error.response.data : null;
        })
    }
}

export default RestClient;