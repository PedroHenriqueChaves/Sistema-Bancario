package sistemabancariofx.modelo;

/**
 * Tipos de movimentações registradas no extrato de uma conta bancária.
 */
public enum TipoMovimentacao {

    ABERTURA("Abertura de conta"),
    DEPOSITO("Depósito"),
    SAQUE("Saque"),
    TRANSFERENCIA_SAIDA("Transferência enviada"),
    TRANSFERENCIA_ENTRADA("Transferência recebida"),
    RENDIMENTO("Rendimento de juros");

    private final String rotulo;

    TipoMovimentacao(String rotulo) {
        this.rotulo = rotulo;
    }

    public String getRotulo() {
        return rotulo;
    }
}
