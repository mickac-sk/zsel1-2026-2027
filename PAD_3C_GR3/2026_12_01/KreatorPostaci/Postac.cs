namespace KreatorPostaci
{
    public abstract class Postac
    {
        public string Nick { get; set; }
        public int Sila { get; set; }
        public int Magia { get; set; }

        public abstract int ObliczHP();
        public abstract int ObliczMoc();

        public string NazwaKlasy()
        {
            return this.GetType().Name;
        }
    }

    public class Wojownik : Postac
    {
        public override int ObliczHP()
        {
            throw new NotImplementedException();
        }

        public override int ObliczMoc()
        {
            throw new NotImplementedException();
        }
    }
}
