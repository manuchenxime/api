import axios from "axios";

function DoadorService(){
async function listar(){
    const dados = await axios.get("/doadores")
   return Array.isArray(dados.data) ? dados.data : dados.data.dados || []
}


async function criar(dados) {
    const resposta = await axios.post("/doadores", dados)
    return resposta
}

async function editar(dados, id) {
    const resposta = await axios.put(`/doadores/${id}`, dados)
    return resposta
}
async function excluir(id) {
    const resposta = await axios.delete(`/doadores/${id}`)
    return resposta
}

return {listar, criar, editar, excluir}
}
export default DoadorService