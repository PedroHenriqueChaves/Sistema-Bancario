package sistemabancariofx.modelo;

import java.math.BigDecimal;
import java.time.LocalDateTime;

/**
 * Registro imutável de uma movimentação financeira ocorrida em uma conta.
 */
public final class Movimentacao {

    private final LocalDateTime dataHora;
    private final TipoMovimentacao tipo;
    private final BigDecimal valor;
    private final BigDecimal saldoApos;
    private final String descricao;

    public Movimentacao(LocalDateTime dataHora,
                        TipoMovimentacao tipo,
                        BigDecimal valor,
                        BigDecimal saldoApos,
                        String descricao) {
        this.dataHora = dataHora;
        this.tipo = tipo;
        this.valor = valor;
        this.saldoApos = saldoApos;
        this.descricao = descricao;
    }

    public LocalDateTime getDataHora() {
        return dataHora;
    }

    public TipoMovimentacao getTipo() {
        return tipo;
    }

    public BigDecimal getValor() {
        return valor;
    }

    public BigDecimal getSaldoApos() {
        return saldoApos;
    }

    public String getDescricao() {
        return descricao;
    }
}
