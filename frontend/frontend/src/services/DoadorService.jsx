
import axios from "axios"

const api = axios.create({
    baseURL: "http://localhost:8000"
})

function DoadorService() {

    async function listar() {
        const response = await api.get("/doadores")

        return Array.isArray(response.data)
            ? response.data
            : response.data.dados || []
    }

    async function adicionar(dados) {
        const response = await api.post("/doadores", dados)

        return response.data
    }

    async function editar(id, dados) {
        const response = await api.put(`/doadores/${id}`, dados)

        return response.data
    }

    async function deletar(id) {
        const response = await api.delete(`/doadores/${id}`)

        return response.data
    }

    return {
        listar,
        adicionar,
        editar,
        deletar
    }
}

export default DoadorService
