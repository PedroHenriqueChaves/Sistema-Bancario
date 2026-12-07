package sistemabancariofx.modelo;

/**
 * Exceção de domínio lançada quando uma regra de negócio bancária é violada.
 */
public class OperacaoBancariaException extends RuntimeException {

    public OperacaoBancariaException(String mensagem) {
        super(mensagem);
    }
}
