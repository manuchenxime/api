
import { useState, useEffect } from "react"
import DoadorService from "../services/DoadorService"

function Index() {
    const [loading, setLoading] = useState(true)
    const [error, setError] = useState(false)
    const [doadores, setDoadores] = useState([])
    const [nome, setNome] = useState("")
    const [tipo_sanguineo, setTipo_sanguineo] = useState("")
    const [email, setEmail] = useState("")

    const service = DoadorService()

    async function load(service) {
        try {
            const dados = await service.listar()
            setDoadores(dados)
        } catch (error) {
            console.log("Erro: " + error)
            setError(true)
        } finally {
            setLoading(false)
        }
    }

async function adicionar(e) {
    e.preventDefault()

    const dados = {
            nome: nome,
            tipo_sanguineo: tipo_sanguineo,
            email: email
        }

    try {
            await service.adicionar(dados)

            setNome("")
            setTipo_sanguineo("")
            setEmail("")

            await load(service)

        } catch (error) {
            console.log("Erro ao cadastrar: " + error)
        }
    }

    useEffect(() => {
        load(service)
    }, [])

    if (loading) {
        return <h1>Loading...</h1>
    }

    if (error) {
        return <h1>Cannot get donors</h1>
    }

    return (
        <>
        <form onSubmit={adicionar}>
<input type="text" value={nome} placeholder="Digite seu nome completo" onChange={(e) => setNome(e.target.value)} />

<input type="text" value={tipo_sanguineo} placeholder="Informe seu tipo sanguíneo" onChange={(e) => setTipo_sanguineo(e.target.value)} />

<input type="text" value={email} placeholder="Digite seu email" onChange={(e) => setEmail(e.target.value)} />
<button type="submit">Cadastrar</button>
</form>

            {doadores.map((doador) => (
                <div key={doador.id}>
                    <p>{doador.nome}</p>
                </div>
            ))}
        </>
    )
}

export default Index
