package sistemabancariofx.modelo;

import java.util.ArrayList;
import java.util.Collections;
import java.util.List;

/**
 * Representa um cliente do banco e suas contas vinculadas (relacionamento 1:N).
 */
public class Cliente {

    private final String nome;
    private final String cpf;
    private final List<Conta> contas = new ArrayList<>();

    public Cliente(String nome, String cpf) {
        this.nome = Validacoes.exigirTextoObrigatorio(nome, "Nome do cliente");
        this.cpf = validarCpf(cpf);
    }

    private static String validarCpf(String cpf) {
        String normalizado = Validacoes.exigirTextoObrigatorio(cpf, "CPF");
        String digitos = normalizado.replaceAll("\\D", "");
        if (digitos.length() != 11) {
            throw new OperacaoBancariaException("CPF deve conter 11 dígitos.");
        }
        return normalizado;
    }

    public void adicionarConta(Conta conta) {
        if (conta == null) {
            throw new OperacaoBancariaException("Conta não pode ser nula.");
        }
        if (!contas.contains(conta)) {
            contas.add(conta);
        }
    }

    public List<Conta> getContas() {
        return Collections.unmodifiableList(contas);
    }

    public String getNome() {
        return nome;
    }

    public String getCpf() {
        return cpf;
    }

    @Override
    public String toString() {
        return String.format("Cliente: %s | CPF: %s | Contas: %d", nome, cpf, contas.size());
    }
}
