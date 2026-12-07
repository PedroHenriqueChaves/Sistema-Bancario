package sistemabancariofx.modelo;

import java.math.BigDecimal;

/**
 * Conta corrente com limite de cheque especial cadastrado e taxa mensal fixa de manutenção.
 */
public class ContaCorrente extends Conta {

    private final BigDecimal limite;
    private final BigDecimal taxaMensal;

    public ContaCorrente(String numero, String titular,
                         BigDecimal saldoInicial, BigDecimal limite, BigDecimal taxaMensal) {
        super(numero, titular, saldoInicial);
        this.limite = Validacoes.exigirValorNaoNegativo(limite, "Limite");
        this.taxaMensal = Validacoes.exigirValorNaoNegativo(taxaMensal, "Taxa mensal");
    }

    public BigDecimal getLimite() {
        return limite;
    }

    public BigDecimal getTaxaMensal() {
        return taxaMensal;
    }

    @Override
    public BigDecimal calcularTributo() {
        return taxaMensal;
    }

    @Override
    public String getTipo() {
        return "Corrente";
    }
}
