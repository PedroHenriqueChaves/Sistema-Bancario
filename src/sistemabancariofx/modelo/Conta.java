package sistemabancariofx.modelo;

import java.math.BigDecimal;

/**
 * Classe abstrata base para contas bancárias, encapsulando saldo e operações fundamentais.
 */
public abstract class Conta implements Tributavel {

    private final String numero;
    private final String titular;
    private BigDecimal saldo;

    protected Conta(String numero, String titular, BigDecimal saldoInicial) {
        this.numero = Validacoes.exigirTextoObrigatorio(numero, "Número da conta");
        this.titular = Validacoes.exigirTextoObrigatorio(titular, "Titular");
        this.saldo = Validacoes.exigirValorNaoNegativo(saldoInicial, "Saldo inicial");
    }

    public String getNumero() {
        return numero;
    }

    public String getTitular() {
        return titular;
    }

    public BigDecimal getSaldo() {
        return saldo;
    }

    /**
     * Realiza um depósito na conta.
     *
     * @param valor valor positivo a depositar
     * @return saldo atualizado após o depósito
     */
    public BigDecimal depositar(BigDecimal valor) {
        BigDecimal valorNormalizado = Validacoes.exigirValorPositivo(valor, "Valor de depósito");
        saldo = saldo.add(valorNormalizado);
        return saldo;
    }

    /**
     * Realiza um saque na conta, validando disponibilidade de saldo.
     *
     * @param valor valor positivo a sacar
     * @return saldo atualizado após o saque
     */
    public BigDecimal sacar(BigDecimal valor) {
        BigDecimal valorNormalizado = Validacoes.exigirValorPositivo(valor, "Valor de saque");
        if (valorNormalizado.compareTo(saldo) > 0) {
            throw new OperacaoBancariaException("Saldo insuficiente.");
        }
        saldo = saldo.subtract(valorNormalizado);
        return saldo;
    }

    /**
     * Calcula o tributo específico de acordo com o tipo de conta.
     */
    @Override
    public abstract BigDecimal calcularTributo();

    /**
     * Retorna o nome amigável do tipo da conta.
     */
    public abstract String getTipo();

    @Override
    public String toString() {
        return String.format("%s | %s | R$ %s", numero, titular, saldo.toPlainString());
    }
}
