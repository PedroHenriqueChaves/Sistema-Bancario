package sistemabancariofx.modelo;

import java.math.BigDecimal;
import java.math.RoundingMode;
import java.util.ArrayList;
import java.util.Collections;
import java.util.List;

/**
 * Agregado raiz que mantém as contas e clientes registrados em memória.
 */
public class Banco {

    private final List<Conta> contas = new ArrayList<>();
    private final List<Cliente> clientes = new ArrayList<>();

    public void adicionarConta(Conta conta) {
        if (conta == null) {
            throw new OperacaoBancariaException("Conta não pode ser nula.");
        }
        if (buscar(conta.getNumero()) != null) {
            throw new OperacaoBancariaException("Já existe uma conta com o número " + conta.getNumero() + ".");
        }
        contas.add(conta);
    }

    public void adicionarCliente(Cliente cliente) {
        if (cliente == null) {
            throw new OperacaoBancariaException("Cliente não pode ser nulo.");
        }
        clientes.add(cliente);
    }

    public List<Conta> getContas() {
        return Collections.unmodifiableList(contas);
    }

    public List<Cliente> getClientes() {
        return Collections.unmodifiableList(clientes);
    }

    /**
     * Busca uma conta pelo número informado.
     *
     * @return a conta correspondente, ou null se não encontrada
     */
    public Conta buscar(String numero) {
        if (numero == null || numero.trim().isEmpty()) {
            return null;
        }
        String chave = numero.trim();
        for (Conta conta : contas) {
            if (conta.getNumero().equals(chave)) {
                return conta;
            }
        }
        return null;
    }

    /**
     * Soma os tributos de todas as contas cadastradas usando polimorfismo.
     */
    public BigDecimal totalTributos() {
        BigDecimal total = BigDecimal.ZERO.setScale(2, RoundingMode.HALF_UP);
        for (Conta conta : contas) {
            total = total.add(conta.calcularTributo());
        }
        return total.setScale(2, RoundingMode.HALF_UP);
    }
}
