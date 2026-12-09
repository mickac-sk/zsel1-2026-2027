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
            return 100 + Sila * 10;
        }

        public override int ObliczMoc()
        {
            return 10 + Magia * 10; 
        }
    }

    public class Mag : Postac
    {
        public override int ObliczHP()
        {
            return 10 + Sila * 10;
        }

        public override int ObliczMoc()
        {
            return 100 + Magia * 10;
        }
    }

    public class Lotrzyk : Postac
    {
        public override int ObliczHP()
        {
            return 50 + Sila * 8;
        }

        public override int ObliczMoc()
        {
            return 40 + Magia * 4;
        }
    }
}
