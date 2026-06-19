const apis="http://127.0.0.1:8000/api/"

class Api{
    async bachelier(){
        return await axios.get(apis+'verifier/bachelier/liste')
    }

    async universitaire(){
        return await axios.get(apis+'verifier/universitaire/liste')
    }

    async ValiderBachelier(){
        return await axios.get(apis+'valider/bachelier/liste')
    }

}

export const api=new Api();