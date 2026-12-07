
import axios from "axios"

function DoadorService() {

    async function listar() {
        const response = await axios.get("/doadores")

        return Array.isArray(response.data)
            ? response.data
            : response.data.dados || []
    }

    async function adicionar(dados) {
        const response = await axios.post("/doadores", dados)

        return response.data
    }

    async function editar(id, dados) {
        const response = await axios.put(`/doadores/${id}`, dados)

        return response.data
    }

    async function deletar(id) {
        const response = await axios.delete(`/doadores/${id}`)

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
