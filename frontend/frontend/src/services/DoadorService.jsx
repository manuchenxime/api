import axios from "axios";


function DoadorService(){
async function listar() {
    const dados = await axios.get("url");
    return Array.isArray(dados.data) ? dados.data : dados.data.dados || []
}

async function adicionar(dados) {
    const resposta = await axios.post("url", dados)
    return resposta.data
}

async function editar(dados){
    const resposta = await axios.put("url", dados)
    return resposta.data
}

async function deletar(dados) {
    const resposta = await axios.delete("url", {data:dados})
    return resposta.data
}

return {listar, deletar, editar, adicionar}
}
export default DoadorService